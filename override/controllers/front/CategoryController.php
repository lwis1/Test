<?php
class CategoryController extends CategoryControllerCore
{
    public function hookHeader()
    {
        $this->context->controller->registerStylesheet(
            'custom-css',
            'themes/classic/assets/css/custom.css'
        );
        
        $this->context->controller->registerJavascript(
            'custom-js',
            'themes/classic/assets/js/custom.js'
        );
    }

    public function initContent()
    {
        parent::initContent();

        $id_lang = (int)$this->context->language->id;
        $category = $this->category;
        $subcategories = $category->getSubCategories($id_lang);

        foreach ($subcategories as &$subcat) {
            $catObj = new Category((int)$subcat['id_category'], $id_lang);

            $subcat['image_url'] = $this->context->link->getCatImageLink(
                $catObj->link_rewrite,
                $catObj->id_category,
                'medium_default'
            );

            $sql = 'SELECT COUNT(DISTINCT p.id_product)
                    FROM '._DB_PREFIX_.'product p
                    INNER JOIN '._DB_PREFIX_.'category_product cp
                        ON (p.id_product = cp.id_product)
                    WHERE cp.id_category = '.(int)$subcat['id_category'].'
                    AND p.active = 1';
            $subcat['nb_products'] = (int) Db::getInstance()->getValue($sql);
        }

        $this->context->smarty->assign('subcategories', $subcategories);
    }
}