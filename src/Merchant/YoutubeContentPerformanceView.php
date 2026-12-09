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

class YoutubeContentPerformanceView extends \Google\Collection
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
  protected $collection_key = 'taggedProductIds';
  /**
   * Optional. Merchant Center Account ID. Can be stand alone account or a sub-
   * account. **This field cannot be used for filtering the results.**
   *
   * @var string
   */
  public $accountId;
  /**
   * The channel id.
   *
   * @var string
   */
  public $channelId;
  /**
   * The channel title.
   *
   * @var string
   */
  public $channelTitle;
  /**
   * The number of product clicks.
   *
   * @var string
   */
  public $clicks;
  protected $commissionsType = Price::class;
  protected $commissionsDataType = '';
  /**
   * The content type of the creator content.
   *
   * @var string
   */
  public $contentType;
  /**
   * The conversion rate. This measures the ratio of orders to clicks.
   *
   * @var 
   */
  public $conversionRate;
  protected $dateType = Date::class;
  protected $dateDataType = '';
  protected $grossSalesType = Price::class;
  protected $grossSalesDataType = '';
  /**
   * The number of product impressions.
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
  protected $platformCommissionsType = Price::class;
  protected $platformCommissionsDataType = '';
  protected $publishedDateType = Date::class;
  protected $publishedDateDataType = '';
  protected $sellerCommissionsType = Price::class;
  protected $sellerCommissionsDataType = '';
  /**
   * The number of subscribers of the creator channel.
   *
   * @var string
   */
  public $subscriberCount;
  /**
   * Set of unique [product
   * IDs](https://support.google.com/merchants/answer/188494#id) tagged on the
   * YouTube video. These IDs correspond to the `offer_id` in the Products API.
   *
   * @var string[]
   */
  public $taggedProductIds;
  /**
   * The video title.
   *
   * @var string
   */
  public $title;
  /**
   * The video id.
   *
   * @var string
   */
  public $videoId;
  /**
   * The number of YouTube views.
   *
   * @var string
   */
  public $views;

  /**
   * Optional. Merchant Center Account ID. Can be stand alone account or a sub-
   * account. **This field cannot be used for filtering the results.**
   *
   * @param string $accountId
   */
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  /**
   * @return string
   */
  public function getAccountId()
  {
    return $this->accountId;
  }
  /**
   * The channel id.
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
   * The channel title.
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
  /**
   * The content type of the creator content.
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
   * The number of product impressions.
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
   * Optional. The commissions amount funded by the platform (pending and paid).
   *
   * @param Price $platformCommissions
   */
  public function setPlatformCommissions(Price $platformCommissions)
  {
    $this->platformCommissions = $platformCommissions;
  }
  /**
   * @return Price
   */
  public function getPlatformCommissions()
  {
    return $this->platformCommissions;
  }
  /**
   * The published date of the creator content.
   *
   * @param Date $publishedDate
   */
  public function setPublishedDate(Date $publishedDate)
  {
    $this->publishedDate = $publishedDate;
  }
  /**
   * @return Date
   */
  public function getPublishedDate()
  {
    return $this->publishedDate;
  }
  /**
   * Optional. The commissions amount funded by sellers (pending and paid).
   *
   * @param Price $sellerCommissions
   */
  public function setSellerCommissions(Price $sellerCommissions)
  {
    $this->sellerCommissions = $sellerCommissions;
  }
  /**
   * @return Price
   */
  public function getSellerCommissions()
  {
    return $this->sellerCommissions;
  }
  /**
   * The number of subscribers of the creator channel.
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
   * Set of unique [product
   * IDs](https://support.google.com/merchants/answer/188494#id) tagged on the
   * YouTube video. These IDs correspond to the `offer_id` in the Products API.
   *
   * @param string[] $taggedProductIds
   */
  public function setTaggedProductIds($taggedProductIds)
  {
    $this->taggedProductIds = $taggedProductIds;
  }
  /**
   * @return string[]
   */
  public function getTaggedProductIds()
  {
    return $this->taggedProductIds;
  }
  /**
   * The video title.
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
   * The video id.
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
class_alias(YoutubeContentPerformanceView::class, 'Google_Service_Merchant_YoutubeContentPerformanceView');
