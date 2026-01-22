<?php

namespace App\FrontModule\Presenters;

use App\FrontModule\Components\CarouselControl\CarouselControl;
use App\FrontModule\Components\CarouselControl\CarouselControlFactory;
use App\Model\Facades\CategoriesFacade;
use App\Model\Facades\ProductsFacade;

class HomepagePresenter extends BasePresenter {
  private CategoriesFacade $categoriesFacade;
  private ProductsFacade $productsFacade;
  private CarouselControlFactory $carouselControlFactory;

  public function renderDefault(): void {
    // Kategorie pro horní dlaždice podle názvu
    //$this->template->categories = $this->categoriesFacade->findCategories(['order' => 'title']);
    $this->template->categories = $this->categoriesFacade->findCategoriesWithProducts(['order' => 'title']);

    // Nejprodávanější produkty pro statický carousel
    $topProducts = $this->productsFacade->getTopSellers(5);
    if (!count($topProducts)) {
      // Fallback pro případ, že v objednávkách ještě nic není – zobrazíme prvních pár produktů
      $topProducts = $this->productsFacade->findProductsForStaticCarousel(['order' => 'title'], 0, 5);
    }
    $this['carouselStatic']->setTitle('Nejprodávanější produkty');
    $this['carouselStatic']->setProducts($topProducts);
    $this['carouselStatic']->setShowMore(false);


    //načtení kategorií pro dynamické carousely
    $carouselCategories = $this->categoriesFacade->findCarouselCategories();

    $carouselCategoriesData = [];
    foreach ($carouselCategories as $category) {
      $carouselProducts = $this->productsFacade->findProducts(['category_id' => $category->categoryId, 'order' => 'title'], 0, 10);
      if (count($carouselProducts) < 4) {
        continue; // přeskočíme kategorie s méně než 4 produkty
      }
      $carouselCategoriesData[] = [
        'category' => $category,
        'products' => $carouselProducts,
        'moreLink' => $this->link('Product:list', ['categoryId' => $category->categoryId]),
      ];
    }
    $this->template->carouselCategoriesData = $carouselCategoriesData;

    
  }

  protected function createComponentCarousel(): CarouselControl {
    return $this->carouselControlFactory->create();
  }

  protected function createComponentCarouselStatic(): CarouselControl {
    $ctrl = $this->carouselControlFactory->create();
    $ctrl->setShowMore(false);
    return $ctrl;
  }

  // injections
  public function injectCategoriesFacade(CategoriesFacade $categoriesFacade): void {
    $this->categoriesFacade = $categoriesFacade;
  }

  public function injectProductsFacade(ProductsFacade $productsFacade): void {
    $this->productsFacade = $productsFacade;
  }

  public function injectCarouselControlFactory(CarouselControlFactory $factory): void {
    $this->carouselControlFactory = $factory;
  }
}
