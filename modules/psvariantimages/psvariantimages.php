<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

class PsVariantImages extends Module
{
    public function __construct()
    {
        $this->name = 'psvariantimages';
        $this->version = '1.0.0';
        $this->author = 'Custom';
        $this->tab = 'front_office_features';
        parent::__construct();

        $this->displayName = $this->l('Variant Images for Main Variants');
        $this->description = $this->l('Affiche chaque déclinaison avec son image correspondante.');
    }

    public function install()
    {
        return parent::install();
    }
}
