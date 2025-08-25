<?php

class Cart extends CartCore
{
    public function getProducts(
        $refresh = false,
        $id_product = false,
        $id_country = null,
        $fullInfos = true) {
        
        $products = parent::getProducts($refresh, $id_product, $id_country, $fullInfos);

        foreach ($products as &$product) {

            $id_product = (int)$product['id_product'];
            $categories = Product::getProductCategoriesFull($id_product, Context::getContext()->language->id);
            $lowestCategory = '';
            $maxDepth = 0; 

            foreach ($categories as $cat) {
    
                if (strtolower($cat['name']) !== 'accueil' && (int)$cat['level_depth'] >= $maxDepth) {
                    $maxDepth = (int)$cat['level_depth'];
                    $lowestCategory = $cat['name'];
                }
            }

            $product['lowest_subcategory'] = $lowestCategory;
        }

        return $products;
    }
}
