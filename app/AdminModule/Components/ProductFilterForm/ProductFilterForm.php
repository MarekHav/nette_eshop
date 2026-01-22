<?php

namespace App\AdminModule\Components\ProductFilterForm;

use App\Model\Facades\CategoriesFacade;
use Nette;
use Nette\Application\UI\Form;
use Nette\Forms\Controls\SubmitButton;
use Nette\SmartObject;
use Nextras\FormsRendering\Renderers\Bs4FormRenderer;
use Nextras\FormsRendering\Renderers\FormLayout;

/**
 * Class ProductFilterForm
 * @package App\AdminModule\Components\ProductFilterForm
 *
 * @method onFinished(array $values)
 * @method onCancel()
 */
class ProductFilterForm extends Form
{
    use SmartObject;

    /** @var callable[] $onFinished */
    public array $onFinished = [];

    private CategoriesFacade $categoriesFacade;

    /**
     * ProductFilterForm constructor.
     * @param CategoriesFacade $categoriesFacade
     * @param Nette\ComponentModel\IContainer|null $parent
     * @param string|null $name
     */
    public function __construct(CategoriesFacade $categoriesFacade, Nette\ComponentModel\IContainer $parent = null, string $name = null)
    {
        parent::__construct($parent, $name);
        $this->setRenderer(new Bs4FormRenderer(FormLayout::INLINE));
        $this->categoriesFacade = $categoriesFacade;
        $this->createSubcomponents();
    }

    private function createSubcomponents(): void
    {
        #region kategorie
        $categories = $this->categoriesFacade->findCategories();
        $categoriesArr = [];
        foreach ($categories as $category) {
            $categoriesArr[$category->categoryId] = $category->title;
        }

        $this->addSelect('categoryId', 'Kategorie', $categoriesArr)
            ->setPrompt('Všechny kategorie')
            ->setHtmlAttribute('class', 'form-control form-control-sm')
            ->setRequired(false);
        #endregion kategorie

        #region dostupnost
        $this->addSelect('availability', 'Dostupnost', [
            'stock' => 'Skladem',
            'out'   => 'Nedostupné'
        ])
            ->setPrompt('Vše')
            ->setRequired(false);
        #endregion dostupnost

        $this->addSubmit('filter', 'Filtrovat')
            ->onClick[] = function (SubmitButton $button) {
            $values = $this->getValues('array');
            $this->onFinished($values);
        };
    }
}