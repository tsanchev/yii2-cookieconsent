<?php

namespace tsanchev\cookieconsent;

use \yii\web\AssetBundle;

class CookieConsentAsset extends AssetBundle {

	public $sourcePath = '@bower/cookieconsent/build';

	public $css = [
		'cookieconsent.min.css',
	];

	public $js = [
		'cookieconsent.min.js',
	];

	public function init()
	{
		$sourcePath = \Yii::getAlias($this->sourcePath, false);

		if ($sourcePath === false
			|| !is_file($sourcePath . '/cookieconsent.min.css')
			|| !is_file($sourcePath . '/cookieconsent.min.js')) {
			// Use the same version online when the local package is unavailable.
			$this->sourcePath = null;
			$this->baseUrl = 'https://cdn.jsdelivr.net/npm/cookieconsent@3.1.1/build';
		}

		parent::init();
	}
}
