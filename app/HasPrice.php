<?php

namespace App;

trait HasPrice
{
    // там где будем использовать она выводит цену с 2 знаками после запятой например у цена продукта
    public function getFormattedPriceAttribute(){
        return number_format($this->price, 2);
    }
}
