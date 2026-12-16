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

class YoutubeIndividualCampaignStatsView extends \Google\Model
{
  /**
   * The ID of the campaign. **Condition on `campaign_id` is required in the
   * `WHERE` clause.** Cannot be selected.
   *
   * @var string
   */
  public $campaignId;
  /**
   * The avatar URI of the creator channel.
   *
   * @var string
   */
  public $channelAvatarUri;
  /**
   * The ID of the creator channel.
   *
   * @var string
   */
  public $channelId;
  /**
   * The title of the creator channel.
   *
   * @var string
   */
  public $channelTitle;
  /**
   * Number of product clicks.
   *
   * @var string
   */
  public $clicks;
  protected $commissionsType = Price::class;
  protected $commissionsDataType = '';
  /**
   * Conversion rate.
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
  /**
   * Number of Live streams.
   *
   * @var string
   */
  public $liveCount;
  protected $netSalesType = Price::class;
  protected $netSalesDataType = '';
  /**
   * Number of orders.
   *
   * @var string
   */
  public $orders;
  /**
   * A string containing all product titles, separated by newlines ('\n').
   *
   * @var string
   */
  public $productTitles;
  /**
   * Number of Shorts.
   *
   * @var string
   */
  public $shortsCount;
  /**
   * Number of Stories.
   *
   * @var string
   */
  public $storyCount;
  /**
   * Total video count. Includes videos, shorts, live streams, and stories.
   *
   * @var string
   */
  public $videoCount;
  /**
   * Number of YouTube views.
   *
   * @var string
   */
  public $views;

  /**
   * The ID of the campaign. **Condition on `campaign_id` is required in the
   * `WHERE` clause.** Cannot be selected.
   *
   * @param string $campaignId
   */
  public function setCampaignId($campaignId)
  {
    $this->campaignId = $campaignId;
  }
  /**
   * @return string
   */
  public function getCampaignId()
  {
    return $this->campaignId;
  }
  /**
   * The avatar URI of the creator channel.
   *
   * @param string $channelAvatarUri
   */
  public function setChannelAvatarUri($channelAvatarUri)
  {
    $this->channelAvatarUri = $channelAvatarUri;
  }
  /**
   * @return string
   */
  public function getChannelAvatarUri()
  {
    return $this->channelAvatarUri;
  }
  /**
   * The ID of the creator channel.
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
   * The title of the creator channel.
   *
   * @param string $channelTitle
   */
  public function setChannelTitle($channelTitle)
  {
    $this->channelTitle = $channelTitle;
  }
  /**
   * @return string
   */
  public function getChannelTitle()
  {
    return $this->channelTitle;
  }
  /**
   * Number of product clicks.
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
   * Net commission amount includes both purchase and refunds.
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
   * Segment. Required in the `WHERE` clause. Cannot be selected.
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
   * Number of Live streams.
   *
   * @param string $liveCount
   */
  public function setLiveCount($liveCount)
  {
    $this->liveCount = $liveCount;
  }
  /**
   * @return string
   */
  public function getLiveCount()
  {
    return $this->liveCount;
  }
  /**
   * Net sales amount includes both purchase and refunds.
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
   * A string containing all product titles, separated by newlines ('\n').
   *
   * @param string $productTitles
   */
  public function setProductTitles($productTitles)
  {
    $this->productTitles = $productTitles;
  }
  /**
   * @return string
   */
  public function getProductTitles()
  {
    return $this->productTitles;
  }
  /**
   * Number of Shorts.
   *
   * @param string $shortsCount
   */
  public function setShortsCount($shortsCount)
  {
    $this->shortsCount = $shortsCount;
  }
  /**
   * @return string
   */
  public function getShortsCount()
  {
    return $this->shortsCount;
  }
  /**
   * Number of Stories.
   *
   * @param string $storyCount
   */
  public function setStoryCount($storyCount)
  {
    $this->storyCount = $storyCount;
  }
  /**
   * @return string
   */
  public function getStoryCount()
  {
    return $this->storyCount;
  }
  /**
   * Total video count. Includes videos, shorts, live streams, and stories.
   *
   * @param string $videoCount
   */
  public function setVideoCount($videoCount)
  {
    $this->videoCount = $videoCount;
  }
  /**
   * @return string
   */
  public function getVideoCount()
  {
    return $this->videoCount;
  }
  /**
   * Number of YouTube views.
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
class_alias(YoutubeIndividualCampaignStatsView::class, 'Google_Service_Merchant_YoutubeIndividualCampaignStatsView');
