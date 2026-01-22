<?php

namespace App\AdminModule\Presenters;

use App\AdminModule\Components\ProductEditForm\ProductEditForm;
use App\AdminModule\Components\ProductEditForm\ProductEditFormFactory;
use App\AdminModule\Components\ProductFilterForm\ProductFilterForm;
use App\AdminModule\Components\ProductFilterForm\ProductFilterFormFactory;
use App\Model\Facades\CategoriesFacade;
use App\Model\Facades\ProductsFacade;

/**
 * Class ProductPresenter
 * @package App\AdminModule\Presenters
 */
class ProductPresenter extends BasePresenter{
  private ProductsFacade $productsFacade;
  private ProductEditFormFactory $productEditFormFactory;

  private ProductFilterFormFactory $productFilterFormFactory;

  private CategoriesFacade $categoriesFacade;

    /** @persistent */
    public $categoryId = null;

    /** @persistent */
    public $availability = null;

    public function renderDefault(int $page = 1): void
    {
        // 1. Příprava filtrů (zůstává stejná)
        $filters = ['order' => 'title'];

        if ($this->categoryId) {
            $filters['category_id'] = $this->categoryId;
        }

        // Repository jsme upravili tak, aby bralo true/false, takže toto je v pořádku
        if ($this->availability === 'stock') {
            $filters['available'] = true;
        } elseif ($this->availability === 'out') {
            $filters['available'] = false;
        }

        // 2. NOVÉ: Zjistíme, kolik produktů odpovídá filtrům celkem
        // (Předpokládám, že jsi přidal metodu findFilteredProductsCount i do ProductsFacade)
        $productsCount = $this->productsFacade->findFilteredProductsCount($filters);

        // 3. NOVÉ: Nastavení Paginatoru
        $paginator = new \Nette\Utils\Paginator;
        $paginator->setItemCount($productsCount);
        $paginator->setItemsPerPage(8);
        $paginator->setPage($page);

        $this->template->products = $this->productsFacade->findFilteredProducts(
            $filters,
            $paginator->getOffset(),
            $paginator->getLength()
        );

        $this->template->paginator = $paginator;

        $this['filterForm']->setDefaults([
            'categoryId' => $this->categoryId,
            'availability' => $this->availability
        ]);
    }

  /**
   * Akce pro úpravu jednoho produktu
   * @param int $id
   * @throws \Nette\Application\AbortException
   */
  public function renderEdit(int $id):void {
    try{
      $product=$this->productsFacade->getProduct($id);
    }catch (\Exception $e){
      $this->flashMessage('Požadovaný produkt nebyl nalezen.', 'error');
      $this->redirect('default');
    }
    if (!$this->user->isAllowed($product,'edit')){
      $this->flashMessage('Požadovaný produkt nemůžete upravovat.', 'error');
      $this->redirect('default');
    }

    $form=$this->getComponent('productEditForm');
    $form->setDefaults($product);
    $this->template->product=$product;
  }

  /**
   * Metoda pro odstranění produktu 
   *
   */
  public function handleDelete(int $id):void {
        try{
      $product=$this->productsFacade->getProduct($id);
    }catch (\Exception $e){
      $this->flashMessage('Požadovaný produkt nebyl nalezen.', 'error');
      $this->redirect('default');
    }
    if (!$this->user->isAllowed($product,'delete')){
      $this->flashMessage('Požadovaný produkt nemůžete odstranit.', 'error');
      $this->redirect('default');
    }

    try{
      $this->productsFacade->deleteProduct($id);
      $this->flashMessage('Produkt byl úspěšně odstraněn.');
    }catch (\Exception $e){
      $this->flashMessage('Produkt se nepodařilo odstranit.','error');
    }
    $this->redirect('default');
  }




  /**
   * Formulář na editaci produktů
   * @return ProductEditForm
   */
  public function createComponentProductEditForm():ProductEditForm {
    $form = $this->productEditFormFactory->create();
    $form->onCancel[]=function(){
      $this->redirect('default');
    };
    $form->onFinished[]=function($message=null){
      if (!empty($message)){
        $this->flashMessage($message);
      }
      $this->redirect('default');
    };
    $form->onFailed[]=function($message=null){
      if (!empty($message)){
        $this->flashMessage($message,'error');
      }
      $this->redirect('default');
    };
    return $form;
  }

    protected function createComponentFilterForm(): ProductFilterForm
    {
        $form = $this->productFilterFormFactory->create();

        $form->setDefaults([
            'categoryId' => $this->categoryId,
            'availability' => $this->availability
        ]);

        $form->onFinished[] = function (array $values) {
            $this->redirect('default', [
                'categoryId' => $values['categoryId'],
                'availability' => $values['availability']
            ]);
        };

        return $form;
    }


  #region injections
  public function injectProductsFacade(ProductsFacade $productsFacade):void {
    $this->productsFacade=$productsFacade;
  }
  public function injectProductEditFormFactory(ProductEditFormFactory $productEditFormFactory):void {
    $this->productEditFormFactory=$productEditFormFactory;
  }
    public function injectProductFilterFormFactory(ProductFilterFormFactory $productFilterFormFactory): void
    {
        $this->productFilterFormFactory = $productFilterFormFactory;
    }
  #endregion injections

}
