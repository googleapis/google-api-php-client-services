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

class YoutubeCreatorPerformanceView extends \Google\Model
{
  /**
   * The id for the creator channel.
   *
   * @var string
   */
  public $channelId;
  /**
   * The number of product clicks.
   *
   * @var string
   */
  public $clicks;
  protected $commissionsType = Price::class;
  protected $commissionsDataType = '';
  /**
   * The conversion rate for the creator channel.
   *
   * @var 
   */
  public $conversionRate;
  protected $dateType = Date::class;
  protected $dateDataType = '';
  protected $grossSalesType = Price::class;
  protected $grossSalesDataType = '';
  /**
   * Optional. The number of product impressions, which is the number of times
   * your tagged products were shown to viewers on the creator's YouTube
   * content.
   *
   * @var string
   */
  public $impressions;
  protected $netSalesType = Price::class;
  protected $netSalesDataType = '';
  /**
   * The number of orders.
   *
   * @var string
   */
  public $orders;
  /**
   * Optional. The number of subscribers of the creator channel. See [YouTube
   * creator performance
   * data](https://support.google.com/merchants/answer/14947975) for more
   * details.
   *
   * @var string
   */
  public $subscriberCount;
  /**
   * The title of the creator channel.
   *
   * @var string
   */
  public $title;
  /**
   * The number of YouTube views.
   *
   * @var string
   */
  public $views;

  /**
   * The id for the creator channel.
   *
   * @param string $channelId
   */
  public function setChannelId($channelId)
  {
    $this->channelId = $channelId;
  }
  /**
   * @return string
   */
  public function getChannelId()
  {
    return $this->channelId;
  }
  /**
   * The number of product clicks.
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
   * The commissions amount (pending and paid).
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
   * Segment. Cannot be selected in the `SELECT` clause. Condition on `date` is
   * required in the `WHERE` clause. When using date-range, reduce the range if
   * `RESOURCE_EXHAUSTED` is returned.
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
   * The gross sales amount, before refunds.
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
   * Optional. The number of product impressions, which is the number of times
   * your tagged products were shown to viewers on the creator's YouTube
   * content.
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
   * The net sales amount (includes both purchase and refunds).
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
   * The number of orders.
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
   * Optional. The number of subscribers of the creator channel. See [YouTube
   * creator performance
   * data](https://support.google.com/merchants/answer/14947975) for more
   * details.
   *
   * @param string $subscriberCount
   */
  public function setSubscriberCount($subscriberCount)
  {
    $this->subscriberCount = $subscriberCount;
  }
  /**
   * @return string
   */
  public function getSubscriberCount()
  {
    return $this->subscriberCount;
  }
  /**
   * The title of the creator channel.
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
   * The number of YouTube views.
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
class_alias(YoutubeCreatorPerformanceView::class, 'Google_Service_Merchant_YoutubeCreatorPerformanceView');
