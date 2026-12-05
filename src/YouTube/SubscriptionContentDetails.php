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

namespace Google\Service\YouTube;

class SubscriptionContentDetails extends \Google\Model
{
  public const ACTIVITY_TYPE_subscriptionActivityTypeUnspecified = 'subscriptionActivityTypeUnspecified';
  /**
   * All public activity.
   */
  public const ACTIVITY_TYPE_all = 'all';
  /**
   * Uploads only.
   */
  public const ACTIVITY_TYPE_uploads = 'uploads';
  /**
   * The type of activity this subscription is for: `all` for all public
   * activity or `uploads` for uploads only. `subscriptions.insert` always
   * creates subscriptions with all public activity enabled; passing `uploads`
   * only changes the immediate response.
   *
   * @var string
   */
  public $activityType;
  /**
   * Output only. The number of new items in the subscription since its content
   * was last read. `subscriptions.list` returns `0` or `1` to indicate whether
   * new content is available when listing the authenticated user's own
   * subscriptions (`mine=true`, or `channelId` matching the caller), and `0`
   * for `subscriptions.insert` and other `subscriptions.list` filters.
   *
   * @var string
   */
  public $newItemCount;
  /**
   * Output only. The approximate number of items that the subscription points
   * to.
   *
   * @var string
   */
  public $totalItemCount;

  /**
   * The type of activity this subscription is for: `all` for all public
   * activity or `uploads` for uploads only. `subscriptions.insert` always
   * creates subscriptions with all public activity enabled; passing `uploads`
   * only changes the immediate response.
   *
   * Accepted values: subscriptionActivityTypeUnspecified, all, uploads
   *
   * @param self::ACTIVITY_TYPE_* $activityType
   */
  public function setActivityType($activityType)
  {
    $this->activityType = $activityType;
  }
  /**
   * @return self::ACTIVITY_TYPE_*
   */
  public function getActivityType()
  {
    return $this->activityType;
  }
  /**
   * Output only. The number of new items in the subscription since its content
   * was last read. `subscriptions.list` returns `0` or `1` to indicate whether
   * new content is available when listing the authenticated user's own
   * subscriptions (`mine=true`, or `channelId` matching the caller), and `0`
   * for `subscriptions.insert` and other `subscriptions.list` filters.
   *
   * @param string $newItemCount
   */
  public function setNewItemCount($newItemCount)
  {
    $this->newItemCount = $newItemCount;
  }
  /**
   * @return string
   */
  public function getNewItemCount()
  {
    return $this->newItemCount;
  }
  /**
   * Output only. The approximate number of items that the subscription points
   * to.
   *
   * @param string $totalItemCount
   */
  public function setTotalItemCount($totalItemCount)
  {
    $this->totalItemCount = $totalItemCount;
  }
  /**
   * @return string
   */
  public function getTotalItemCount()
  {
    return $this->totalItemCount;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(SubscriptionContentDetails::class, 'Google_Service_YouTube_SubscriptionContentDetails');
