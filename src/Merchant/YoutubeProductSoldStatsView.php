<?php
/*
 * Copyright 2014 Google Inc.
 *
 * Licensed under the Apache License, Version 2.0 (the "License"); you may not
 * use this file except in compliance with the License. You may obtain a copy of
 * the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS, WITHOUT
 * WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied. See the
 * License for the specific language governing permissions and limitations under
 * the License.
 */

namespace Google\Service\Merchant;

class YoutubeProductSoldStatsView extends \Google\Model
{
  protected $commissionsType = Price::class;
  protected $commissionsDataType = '';
  protected $dateType = Date::class;
  protected $dateDataType = '';
  protected $grossSalesType = Price::class;
  protected $grossSalesDataType = '';
  protected $netSalesType = Price::class;
  protected $netSalesDataType = '';
  /**
   * Merchant-provided product id.
   *
   * @var string
   */
  public $offerId;
  /**
   * Number of orders.
   *
   * @var string
   */
  public $orders;
  /**
   * Category in merchant's own product taxonomy.
   *
   * @var string
   */
  public $productType;
  /**
   * Title of the product.
   *
   * @var string
   */
  public $title;

  /**
   * Net commission amount (includes both purchase and refunds).
   *
   * @param Price $commissions
   */
  public function setCommissions(Price $commissions)
  {
    $this->commissions = $commissions;
  }
  /**
   * @return Price
   */
  public function getCommissions()
  {
    return $this->commissions;
  }
  /**
   * Date in the Merchant Center account timezone to which metrics apply.
   * Segment. Cannot be present in the `SELECT` clause. Required in the `WHERE`
   * clause.
   *
   * @param Date $date
   */
  public function setDate(Date $date)
  {
    $this->date = $date;
  }
  /**
   * @return Date
   */
  public function getDate()
  {
    return $this->date;
  }
  /**
   * Gross sales amount, excluding refunds.
   *
   * @param Price $grossSales
   */
  public function setGrossSales(Price $grossSales)
  {
    $this->grossSales = $grossSales;
  }
  /**
   * @return Price
   */
  public function getGrossSales()
  {
    return $this->grossSales;
  }
  /**
   * Net sales amount (includes both purchase and refunds).
   *
   * @param Price $netSales
   */
  public function setNetSales(Price $netSales)
  {
    $this->netSales = $netSales;
  }
  /**
   * @return Price
   */
  public function getNetSales()
  {
    return $this->netSales;
  }
  /**
   * Merchant-provided product id.
   *
   * @param string $offerId
   */
  public function setOfferId($offerId)
  {
    $this->offerId = $offerId;
  }
  /**
   * @return string
   */
  public function getOfferId()
  {
    return $this->offerId;
  }
  /**
   * Number of orders.
   *
   * @param string $orders
   */
  public function setOrders($orders)
  {
    $this->orders = $orders;
  }
  /**
   * @return string
   */
  public function getOrders()
  {
    return $this->orders;
  }
  /**
   * Category in merchant's own product taxonomy.
   *
   * @param string $productType
   */
  public function setProductType($productType)
  {
    $this->productType = $productType;
  }
  /**
   * @return string
   */
  public function getProductType()
  {
    return $this->productType;
  }
  /**
   * Title of the product.
   *
   * @param string $title
   */
  public function setTitle($title)
  {
    $this->title = $title;
  }
  /**
   * @return string
   */
  public function getTitle()
  {
    return $this->title;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(YoutubeProductSoldStatsView::class, 'Google_Service_Merchant_YoutubeProductSoldStatsView');
