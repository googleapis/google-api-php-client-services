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

namespace Google\Service\DisplayVideo;

class CommonInStreamAttribute extends \Google\Model
{
  /**
   * Optional. The text on the call-to-action button. Must be set if
   * actionHeadline is set.
   *
   * @var string
   */
  public $actionButtonLabel;
  /**
   * Optional. The headline of the call-to-action banner.
   *
   * @var string
   */
  public $actionHeadline;
  protected $companionBannerType = ImageAsset::class;
  protected $companionBannerDataType = '';
  /**
   * Required. The webpage address that appears with the ad.
   *
   * @var string
   */
  public $displayUrl;
  /**
   * Required. The URL address of the webpage that people reach after they click
   * the ad.
   *
   * @var string
   */
  public $finalUrl;
  /**
   * Output only. The URL address loaded in the background for tracking
   * purposes. In v4 and earlier, this field represents the tracking URL
   * specified by the user manually. This can be found at
   * userSpecifiedTrackingUrl in v5.
   *
   * @var string
   */
  public $trackingUrl;
  /**
   * Optional. The tracking URL specified by the user manually.
   *
   * @var string
   */
  public $userSpecifiedTrackingUrl;
  protected $videoType = YoutubeVideoDetails::class;
  protected $videoDataType = '';

  /**
   * Optional. The text on the call-to-action button. Must be set if
   * actionHeadline is set.
   *
   * @param string $actionButtonLabel
   */
  public function setActionButtonLabel($actionButtonLabel)
  {
    $this->actionButtonLabel = $actionButtonLabel;
  }
  /**
   * @return string
   */
  public function getActionButtonLabel()
  {
    return $this->actionButtonLabel;
  }
  /**
   * Optional. The headline of the call-to-action banner.
   *
   * @param string $actionHeadline
   */
  public function setActionHeadline($actionHeadline)
  {
    $this->actionHeadline = $actionHeadline;
  }
  /**
   * @return string
   */
  public function getActionHeadline()
  {
    return $this->actionHeadline;
  }
  /**
   * Optional. The image which shows next to the video ad.
   *
   * @param ImageAsset $companionBanner
   */
  public function setCompanionBanner(ImageAsset $companionBanner)
  {
    $this->companionBanner = $companionBanner;
  }
  /**
   * @return ImageAsset
   */
  public function getCompanionBanner()
  {
    return $this->companionBanner;
  }
  /**
   * Required. The webpage address that appears with the ad.
   *
   * @param string $displayUrl
   */
  public function setDisplayUrl($displayUrl)
  {
    $this->displayUrl = $displayUrl;
  }
  /**
   * @return string
   */
  public function getDisplayUrl()
  {
    return $this->displayUrl;
  }
  /**
   * Required. The URL address of the webpage that people reach after they click
   * the ad.
   *
   * @param string $finalUrl
   */
  public function setFinalUrl($finalUrl)
  {
    $this->finalUrl = $finalUrl;
  }
  /**
   * @return string
   */
  public function getFinalUrl()
  {
    return $this->finalUrl;
  }
  /**
   * Output only. The URL address loaded in the background for tracking
   * purposes. In v4 and earlier, this field represents the tracking URL
   * specified by the user manually. This can be found at
   * userSpecifiedTrackingUrl in v5.
   *
   * @param string $trackingUrl
   */
  public function setTrackingUrl($trackingUrl)
  {
    $this->trackingUrl = $trackingUrl;
  }
  /**
   * @return string
   */
  public function getTrackingUrl()
  {
    return $this->trackingUrl;
  }
  /**
   * Optional. The tracking URL specified by the user manually.
   *
   * @param string $userSpecifiedTrackingUrl
   */
  public function setUserSpecifiedTrackingUrl($userSpecifiedTrackingUrl)
  {
    $this->userSpecifiedTrackingUrl = $userSpecifiedTrackingUrl;
  }
  /**
   * @return string
   */
  public function getUserSpecifiedTrackingUrl()
  {
    return $this->userSpecifiedTrackingUrl;
  }
  /**
   * Required. Immutable. The YouTube video of the ad.
   *
   * @param YoutubeVideoDetails $video
   */
  public function setVideo(YoutubeVideoDetails $video)
  {
    $this->video = $video;
  }
  /**
   * @return YoutubeVideoDetails
   */
  public function getVideo()
  {
    return $this->video;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(CommonInStreamAttribute::class, 'Google_Service_DisplayVideo_CommonInStreamAttribute');
