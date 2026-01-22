<?php

namespace App\FrontModule\Components\CarouselControl;

use App\Model\Entities\Product;
use Nette\Application\UI\Control;
use Nette\Application\UI\Template;
use App\Model\Facades\ProductsFacade;

/**
 * Jednoducha komponenta pro produktovy carousel.
 * Data (produkty, titulek, odkaz na vice) se predavaji z presenteru.
 */
class CarouselControl extends Control {
  /** @var Product[] */
  private array $products = [];

  private string $title = '';
  private bool $showMore = true;
  private ?string $moreLink = null;
  private ProductsFacade $productsFacade;

  public function __construct(ProductsFacade $productsFacade)
  {
    $this->productsFacade = $productsFacade;
  }

  public function render(): void {
    $template = $this->prepareTemplate('default');
    $template->title = $this->title;
    $template->products = $this->products;
    $template->showMore = $this->showMore;
    $template->moreLink = $this->moreLink;
    $template->render();
  }



  /**
   * Obsluha pridani produktu do kosiku.
   * @param int $productId
   */
  public function handleAddToCart(int $productId):void{
    try {
        $product = $this->productsFacade->getProduct($productId);
    } catch (\Exception $e) {
        $this->getPresenter()->flashMessage('Produkt nebyl nalezen.', 'error');
        $this->getPresenter()->redirect('this');
        return;
    }
    if($product->stockQuantity <= 0){
        $this->getPresenter()->flashMessage('Omlouváme se, tento produkt momentálně není skladem.', 'error');
        $this->getPresenter()->redirect('this');
        return;
    }
    $cart = $this->getPresenter()->getComponent('cart');
    $cart->addToCart($product, 1);
    $this->getPresenter()->flashMessage('Produkt byl přidán do košíku.', 'success');
    $this->getPresenter()->redirect('this');


  }
  

  /**
   * Nastaveni produktu k zobrazeni.
   * @param Product[] $products
   */
  public function setProducts(array $products): void {
    $this->products = $products;
  }

  public function setTitle(string $title): void {
    $this->title = $title;
  }

  public function setShowMore(bool $showMore): void {
    $this->showMore = $showMore;
  }

  public function setMoreLink(?string $moreLink): void {
    $this->moreLink = $moreLink;
  }

  private function prepareTemplate(string $templateName = ''): Template {
    $template = $this->template;
    if (!empty($templateName)) {
      $template->setFile(__DIR__ . '/templates/' . $templateName . '.latte');
    }
    return $template;
  }

}

