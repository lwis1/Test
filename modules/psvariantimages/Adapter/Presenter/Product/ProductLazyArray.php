<?php
use PrestaShop\PrestaShop\Adapter\Presenter\Product\ProductLazyArray as CoreProductLazyArray;

class ProductLazyArrayOverride extends CoreProductLazyArray
{
    public function __construct($context, $imageRetriever, $priceFormatter, $link, $translator, $colorRetriever)
    {
        parent::__construct($context, $imageRetriever, $priceFormatter, $link, $translator, $colorRetriever);
    }

    public function present($product)
    {
        $presentedProduct = parent::present($product);

        // Récupération des images par combinaison
        $imagesByCombination = \Product::getCombinationImages($product['id_product'], $this->context->language->id);

        if (!empty($presentedProduct['main_variants'])) {
            $uniqueColors = []; // Suivi des couleurs déjà ajoutées
            $filteredVariants = [];

            foreach ($presentedProduct['main_variants'] as &$variant) {
                $colorName = $variant['name'];

                // Vérifie si la couleur a déjà été traitée
                if (in_array($colorName, $uniqueColors)) {
                    continue;
                }

                // Ajout de la couleur dans la liste des couleurs vues
                $uniqueColors[] = $colorName;

                // Ajout de l'image cover si disponible
                $ipa = $variant['id_product_attribute'];
                if (isset($imagesByCombination[$ipa]) && count($imagesByCombination[$ipa]) > 0) {
                    $variant['cover'] = $this->imageRetriever->getImage(
                        new \Product($product['id_product'], false, $this->context->language->id),
                        array_values($imagesByCombination[$ipa])[0]
                    );
                }

                // Ajoute la variante filtrée
                $filteredVariants[] = $variant;
            }

            // Remplace la liste par celle filtrée
            $presentedProduct['main_variants'] = $filteredVariants;
        }

        return $presentedProduct;
    }
}
