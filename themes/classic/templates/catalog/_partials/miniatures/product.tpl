{**
 * 2007-2019 PrestaShop and Contributors
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License 3.0 (AFL-3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/AFL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize PrestaShop for your
 * needs please refer to https://www.prestashop.com for more information.
 *
 * @author    PrestaShop SA <contact@prestashop.com>
 * @copyright 2007-2019 PrestaShop SA and Contributors
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 * International Registered Trademark & Property of PrestaShop SA
 *}
{block name='product_miniature_item'}

  {* Produit principal *}
  <article class="product-miniature js-product-miniature" 
           data-id-product="{$product.id_product}" 
           data-id-product-attribute="{$product.id_product_attribute}" 
           itemscope itemtype="http://schema.org/Product">
    <div class="thumbnail-container">
      {if $product.cover}
        <a href="{$product.canonical_url}" class="thumbnail product-thumbnail">
          <img src="{$product.cover.bySize.home_default.url}" 
               alt="{$product.name}" />
        </a>
      {/if}
      <div class="product-description">
        <h2 class="h3 product-title"><a href="{$product.canonical_url}">{$product.name|truncate:30:'...'}</a></h2>
        <div class="product-price-and-shipping">
          <span class="price">{$product.price}</span>
        </div>
      </div>
    </div>
  </article>

  {* Duplication par déclinaison *}
  {if isset($product.main_variants) && $product.main_variants|@count}
    {foreach from=$product.main_variants item=variant}
      <article class="product-miniature js-product-miniature"
               data-id-product="{$product.id_product}"
               data-id-product-attribute="{$variant.id_product_attribute}"
               itemscope itemtype="http://schema.org/Product">
        <div class="thumbnail-container">
          {if isset($variant.cover)}
            <a href="{$variant.url}" class="thumbnail product-thumbnail">
              <img src="{$variant.cover.bySize.home_default.url}" 
                   alt="{$product.name} - {implode(' / ', $variant.attributes)}" />
            </a>
          {else}
            <a href="{$variant.url}" class="thumbnail product-thumbnail">
              <img src="{$product.cover.bySize.home_default.url}" 
                   alt="{$product.name} - {implode(' / ', $variant.attributes)}" />
            </a>
          {/if}
          <div class="product-description">
            <h2 class="h3 product-title">
              <a href="{$variant.url}">
                {$product.name} - {implode(' / ', $variant.attributes)}
              </a>
            </h2>
            <div class="product-price-and-shipping">
              <span class="price">{$product.price}</span>
            </div>
          </div>
        </div>
      </article>
    {/foreach}
  {/if}

{/block}
