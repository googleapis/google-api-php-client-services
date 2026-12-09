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

class YoutubeProductTaggedStatsView extends \Google\Model
{
  /**
   * Number of clicks.
   *
   * @var string
   */
  public $clicks;
  protected $commissionsType = Price::class;
  protected $commissionsDataType = '';
  /**
   * The conversion rate of the product.
   *
   * @var 
   */
  public $conversionRate;
  protected $dateType = Date::class;
  protected $dateDataType = '';
  protected $grossSalesType = Price::class;
  protected $grossSalesDataType = '';
  /**
   * Number of impressions.
   *
   * @var string
   */
  public $impressions;
  protected $netSalesType = Price::class;
  protected $netSalesDataType = '';
  /**
   * Merchant-provided product ID.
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
   * The number of distinct creators that tagged the product.
   *
   * @var string
   */
  public $taggedCreatorCount;
  /**
   * The number of distinct videos that tagged the product.
   *
   * @var string
   */
  public $taggedVideoCount;
  /**
   * Title of the product.
   *
   * @var string
   */
  public $title;
  /**
   * Number of views.
   *
   * @var string
   */
  public $views;

  /**
   * Number of clicks.
   *
   * @param string $clicks
   */
  public function setClicks($clicks)
  {
    $this->clicks = $clicks;
  }
  /**
   * @return string
   */
  public function getClicks()
  {
    return $this->clicks;
  }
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
  public function setConversionRate($conversionRate)
  {
    $this->conversionRate = $conversionRate;
  }
  public function getConversionRate()
  {
    return $this->conversionRate;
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
   * Number of impressions.
   *
   * @param string $impressions
   */
  public function setImpressions($impressions)
  {
    $this->impressions = $impressions;
  }
  /**
   * @return string
   */
  public function getImpressions()
  {
    return $this->impressions;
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
   * Merchant-provided product ID.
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
   * The number of distinct creators that tagged the product.
   *
   * @param string $taggedCreatorCount
   */
  public function setTaggedCreatorCount($taggedCreatorCount)
  {
    $this->taggedCreatorCount = $taggedCreatorCount;
  }
  /**
   * @return string
   */
  public function getTaggedCreatorCount()
  {
    return $this->taggedCreatorCount;
  }
  /**
   * The number of distinct videos that tagged the product.
   *
   * @param string $taggedVideoCount
   */
  public function setTaggedVideoCount($taggedVideoCount)
  {
    $this->taggedVideoCount = $taggedVideoCount;
  }
  /**
   * @return string
   */
  public function getTaggedVideoCount()
  {
    return $this->taggedVideoCount;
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
  /**
   * Number of views.
   *
   * @param string $views
   */
  public function setViews($views)
  {
    $this->views = $views;
  }
  /**
   * @return string
   */
  public function getViews()
  {
    return $this->views;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(YoutubeProductTaggedStatsView::class, 'Google_Service_Merchant_YoutubeProductTaggedStatsView');
