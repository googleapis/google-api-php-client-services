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

class YoutubeCampaignVideosStatsView extends \Google\Model
{
  /**
   * Not specified.
   */
  public const CONTENT_TYPE_CONTENT_TYPE_UNSPECIFIED = 'CONTENT_TYPE_UNSPECIFIED';
  /**
   * Video content streamed in real-time.
   */
  public const CONTENT_TYPE_LIVE_STREAM = 'LIVE_STREAM';
  /**
   * Short-form, vertical video format, typically up to 60 seconds.
   */
  public const CONTENT_TYPE_SHORTS = 'SHORTS';
  /**
   * Ephemeral, short-form video or image collections. Note: YouTube Stories are
   * deprecated.
   */
  public const CONTENT_TYPE_STORY = 'STORY';
  /**
   * Standard on-demand video format (VOD). This includes pre-recorded uploads
   * that are not classified as SHORTS or LIVE_STREAM.
   */
  public const CONTENT_TYPE_VIDEO = 'VIDEO';
  /**
   * Community updates which can include text, images, polls, or videos, shared
   * with channel subscribers.
   */
  public const CONTENT_TYPE_POST = 'POST';
  /**
   * The ID of the campaign. Required filter in `WHERE` clause. Cannot be
   * selected.
   *
   * @var string
   */
  public $campaignId;
  /**
   * The ID of the creator channel. Required filter in `WHERE` clause. Cannot be
   * selected.
   *
   * @var string
   */
  public $channelId;
  /**
   * Number of product clicks.
   *
   * @var string
   */
  public $clicks;
  protected $commissionsType = Price::class;
  protected $commissionsDataType = '';
  /**
   * Video format (e.g. video, shorts, live stream).
   *
   * @var string
   */
  public $contentType;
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
  protected $netSalesType = Price::class;
  protected $netSalesDataType = '';
  /**
   * Number of orders.
   *
   * @var string
   */
  public $orders;
  /**
   * Set of unique [product
   * titles](https://support.google.com/merchants/answer/188494#id) tagged in
   * the video.
   *
   * @var string
   */
  public $productTitles;
  /**
   * The ID of the video.
   *
   * @var string
   */
  public $videoId;
  /**
   * The title of the video.
   *
   * @var string
   */
  public $videoTitle;
  /**
   * Number of YouTube views.
   *
   * @var string
   */
  public $views;

  /**
   * The ID of the campaign. Required filter in `WHERE` clause. Cannot be
   * selected.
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
   * The ID of the creator channel. Required filter in `WHERE` clause. Cannot be
   * selected.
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
  /**
   * Video format (e.g. video, shorts, live stream).
   *
   * Accepted values: CONTENT_TYPE_UNSPECIFIED, LIVE_STREAM, SHORTS, STORY,
   * VIDEO, POST
   *
   * @param self::CONTENT_TYPE_* $contentType
   */
  public function setContentType($contentType)
  {
    $this->contentType = $contentType;
  }
  /**
   * @return self::CONTENT_TYPE_*
   */
  public function getContentType()
  {
    return $this->contentType;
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
   * Set of unique [product
   * titles](https://support.google.com/merchants/answer/188494#id) tagged in
   * the video.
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
   * The ID of the video.
   *
   * @param string $videoId
   */
  public function setVideoId($videoId)
  {
    $this->videoId = $videoId;
  }
  /**
   * @return string
   */
  public function getVideoId()
  {
    return $this->videoId;
  }
  /**
   * The title of the video.
   *
   * @param string $videoTitle
   */
  public function setVideoTitle($videoTitle)
  {
    $this->videoTitle = $videoTitle;
  }
  /**
   * @return string
   */
  public function getVideoTitle()
  {
    return $this->videoTitle;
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
class_alias(YoutubeCampaignVideosStatsView::class, 'Google_Service_Merchant_YoutubeCampaignVideosStatsView');
