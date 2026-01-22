<?php

namespace App\FrontModule\Presenters;

use App\FrontModule\Components\ProductCartForm\ProductCartFormFactory;
use App\FrontModule\Components\ProductCartForm\ProductCartForm;
use App\FrontModule\Components\CarouselControl\CarouselControlFactory;
use App\Model\Facades\ProductsFacade;
use App\Model\Facades\CategoriesFacade;
use Nette\Application\BadRequestException;
use Nette\Application\UI\Multiplier;
use Nette\Utils\Strings;

/**
 * Class ProductPresenter
 * @package App\FrontModule\Presenters
 * @property string $category
 */
class ProductPresenter extends BasePresenter{
  private ProductsFacade $productsFacade;
  private ProductCartFormFactory $productCartFormFactory;
  private CategoriesFacade $categoriesFacade;
  private CarouselControlFactory $carouselControlFactory;

  /** @persistent */
  #public string $category;

  /**
   * Akce pro zobrazení jednoho produktu
   * @param string $url
   * @throws BadRequestException
   */
  public function renderShow(string $url):void {
    try{
      $product = $this->productsFacade->getProductByUrl($url);
    }catch (\Exception $e){
      throw new BadRequestException('Produkt nebyl nalezen.');
    }

    $this->template->product = $product;

    $this->template->stockInfo = $this->productsFacade->getStockUiInfo($product);

    //předání hodnoty ID category do šablony pro product page
    $this->categoryId ??= $product->category?->categoryId;
    $this->template->categoryId = $this->categoryId;
    $this->template->categoryName = $product->category?->title;
    $this->template->productTitle = $product->title;


    //načtení carouselu podobných produktů
    //získání ID kategorie produktu
    $categoryId = $product->category?->categoryId;
    $category = $product->category;
    $carouselProducts = $this->productsFacade->findProducts(['category_id' => $categoryId, 'order' => 'title'], 0, 10);
    $carouselCategoriesData = [];
    $carouselCategoriesData[] = [
        'category' => $category,
        'products' => $carouselProducts,
        'moreLink' => $this->link('Product:list', ['categoryId' => $category->categoryId]),
    ];
    $this->template->carouselCategoriesData = $carouselCategoriesData;




  }



  /** @persistent */
  public ?int $categoryId = null;

  /** @persistent */
  public ?string $q = null;


  /** @persistent */
  public ?int $page = 1;

  /**
   * Akce pro vykreslení přehledu produktů
   */
  public function renderList():void {
    //$this->template->categories = $this->categoriesFacade->findCategories(['order' => 'title']);

    //předání kategorií, které mají alespoň jeden produkt
    $this->template->categories = $this->categoriesFacade->findCategoriesWithProducts(['order' => 'title']);

    $params = ['order' => 'title'];
    if ($this->categoryId) {
        $params['category_id'] = $this->categoryId;
    }

    $query = Strings::trim((string) $this->q);
    //paginator - počet produktů na stránku
    $itemsPerPage = 8;
    $paginator = $this->template->paginator = new \Nette\Utils\Paginator();
    $paginator->setItemsPerPage($itemsPerPage);
    $paginator->setPage($this->page ?? 1);


    if (Strings::length($query) >= 3) {

        $this ->template->paginator->setItemCount($this->productsFacade->findByNameCount($query, $this->categoryId));
        $this->template->products = $this->productsFacade->findByName($query, $this->categoryId, $paginator->getLength(), $paginator->getOffset());
    } else {
        $count_params = $params;
        unset($count_params['order']);
        $paginator->setItemCount($this->productsFacade->findProductsCount($count_params));
        $this->template->products = $this->productsFacade->findProducts($params, $paginator->getOffset(), $paginator->getLength());
    }

    $this->template->categoryId = $this->categoryId;
    $this->template->q = $query;

      $stockInfo = [];
      foreach ($this->template->products as $p) {
          $stockInfo[$p->productId] = $this->productsFacade->getStockUiInfo($p);
      }
      $this->template->stockInfo = $stockInfo;

      #získání názvu kategorie podle categoryId
      if ($this->categoryId){
        $category = $this->categoriesFacade->getCategory($this->categoryId);
        $categoryName = $category ? $category->title : null;
        $this->template->categoryName = $category ? $category->title : null;

      }

  }


    protected function createComponentProductCartForm(): Multiplier
    {
        return new Multiplier(function ($productId) {

            $form = $this->productCartFormFactory->create();
            try {
                $product = $this->productsFacade->getProduct((int) $productId);
                $form->setStockQuantity((int) ($product->stockQuantity ?? 0));
            } catch (\Exception $e) {
                $form->setStockQuantity(0);
            }
            $form->setDefaults([
                'productId' => $productId,
                'count' => 1,
            ]);

            $form->onSubmit[] = function (ProductCartForm $form) {
                try {
                    $product = $this->productsFacade->getProduct((int) $form->values->productId);
                } catch (\Exception $e) {
                    $this->flashMessage('Produkt nebyl nalezen.');
                    $this->redirect('list');
                }

                $count = (int) ($form->values->count ?? 1);
                if ((int) ($product->stockQuantity ?? 0) <= 0) {
                    $this->flashMessage('Produkt není skladem.', 'danger');
                    $this->redirect('this');
                }
                if ($count < 1) {
                    $this->flashMessage('Chybný počet kusů.', 'danger');
                    $this->redirect('this');
                }
                if ($count > (int) $product->stockQuantity) {
                    $this->flashMessage("Maximálně lze objednat {$product->stockQuantity} ks.", 'danger');
                    $this->redirect('this');
                }
                $cart = $this->getComponent('cart');
                $cart->addToCart($product, $count);
                $this->flashMessage('Produkt byl přidán do košíku.');
                $this->redirect('this');
            };

            return $form;
        });
    }




    #region injections
  public function injectProductsFacade(ProductsFacade $productsFacade):void {
    $this->productsFacade=$productsFacade;
  }

  protected function createComponentCarousel(): CarouselControl {
    return $this->carouselControlFactory->create();
  }

  public function injectProductCartFormFactory(ProductCartFormFactory $productCartFormFactory):void {
    $this->productCartFormFactory=$productCartFormFactory;
  }

  public function injectCategoriesFacade(CategoriesFacade $categoriesFacade):void {
    $this->categoriesFacade=$categoriesFacade;
  }

  #endregion injections
}
