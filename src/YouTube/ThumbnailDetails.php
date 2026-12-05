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

class ThumbnailDetails extends \Google\Model
{
  protected $defaultType = Thumbnail::class;
  protected $defaultDataType = '';
  protected $fhdType = Thumbnail::class;
  protected $fhdDataType = '';
  protected $highType = Thumbnail::class;
  protected $highDataType = '';
  protected $maxresType = Thumbnail::class;
  protected $maxresDataType = '';
  protected $mediumType = Thumbnail::class;
  protected $mediumDataType = '';
  protected $qhdType = Thumbnail::class;
  protected $qhdDataType = '';
  protected $shortsAspectRatioType = Thumbnail::class;
  protected $shortsAspectRatioDataType = '';
  protected $standardType = Thumbnail::class;
  protected $standardDataType = '';
  protected $uhdType = Thumbnail::class;
  protected $uhdDataType = '';

  /**
   * The default thumbnail image. For a video (or a resource that refers to a
   * video, such as a playlist item or search result), this image is 120px wide
   * and 90px tall. For a channel, this image is 88px wide and 88px tall.
   *
   * @param Thumbnail $default
   */
  public function setDefault(Thumbnail $default)
  {
    $this->default = $default;
  }
  /**
   * @return Thumbnail
   */
  public function getDefault()
  {
    return $this->default;
  }
  /**
   * The full high definition (1080p) version of the thumbnail image. This image
   * size is available for some non-Shorts videos; YouTube generates at most one
   * of `fhd`, `qhd`, or `uhd` based on the highest resolution the source image
   * supports. This image is 1920px wide and 1080px tall.
   *
   * @param Thumbnail $fhd
   */
  public function setFhd(Thumbnail $fhd)
  {
    $this->fhd = $fhd;
  }
  /**
   * @return Thumbnail
   */
  public function getFhd()
  {
    return $this->fhd;
  }
  /**
   * A high resolution version of the thumbnail image. For a video (or a
   * resource that refers to a video), this image is 480px wide and 360px tall.
   * For a channel, this image is 800px wide and 800px tall.
   *
   * @param Thumbnail $high
   */
  public function setHigh(Thumbnail $high)
  {
    $this->high = $high;
  }
  /**
   * @return Thumbnail
   */
  public function getHigh()
  {
    return $this->high;
  }
  /**
   * A high resolution (720p) version of the thumbnail image. This image size is
   * available for some videos and other resources that refer to videos, such as
   * playlist items or search results. This image is 1280px wide and 720px tall.
   *
   * @param Thumbnail $maxres
   */
  public function setMaxres(Thumbnail $maxres)
  {
    $this->maxres = $maxres;
  }
  /**
   * @return Thumbnail
   */
  public function getMaxres()
  {
    return $this->maxres;
  }
  /**
   * A higher resolution version of the thumbnail image. For a video (or a
   * resource that refers to a video), this image is 320px wide and 180px tall.
   * For a channel, this image is 240px wide and 240px tall.
   *
   * @param Thumbnail $medium
   */
  public function setMedium(Thumbnail $medium)
  {
    $this->medium = $medium;
  }
  /**
   * @return Thumbnail
   */
  public function getMedium()
  {
    return $this->medium;
  }
  /**
   * The quad high definition (1440p / 2K) version of the thumbnail image. This
   * image size is available for some non-Shorts videos; YouTube generates at
   * most one of `fhd`, `qhd`, or `uhd` based on the highest resolution the
   * source image supports. This image is 2560px wide and 1440px tall.
   *
   * @param Thumbnail $qhd
   */
  public function setQhd(Thumbnail $qhd)
  {
    $this->qhd = $qhd;
  }
  /**
   * @return Thumbnail
   */
  public function getQhd()
  {
    return $this->qhd;
  }
  /**
   * The Shorts aspect ratio (9:16) version of the thumbnail image. This image
   * size is available for YouTube Shorts that have a custom thumbnail set. Its
   * dimensions depend on the uploaded image, up to 2160px wide and 3840px tall.
   *
   * @param Thumbnail $shortsAspectRatio
   */
  public function setShortsAspectRatio(Thumbnail $shortsAspectRatio)
  {
    $this->shortsAspectRatio = $shortsAspectRatio;
  }
  /**
   * @return Thumbnail
   */
  public function getShortsAspectRatio()
  {
    return $this->shortsAspectRatio;
  }
  /**
   * A higher resolution version of the thumbnail image than the `high`
   * resolution image. This image size is available for some videos and other
   * resources that refer to videos, such as playlist items or search results.
   * This image is 640px wide and 480px tall.
   *
   * @param Thumbnail $standard
   */
  public function setStandard(Thumbnail $standard)
  {
    $this->standard = $standard;
  }
  /**
   * @return Thumbnail
   */
  public function getStandard()
  {
    return $this->standard;
  }
  /**
   * The ultra-high resolution (4K) version of the thumbnail image. This image
   * size is available for some non-Shorts videos; YouTube generates at most one
   * of `fhd`, `qhd`, or `uhd` based on the highest resolution the source image
   * supports. This image is 3840px wide and 2160px tall.
   *
   * @param Thumbnail $uhd
   */
  public function setUhd(Thumbnail $uhd)
  {
    $this->uhd = $uhd;
  }
  /**
   * @return Thumbnail
   */
  public function getUhd()
  {
    return $this->uhd;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ThumbnailDetails::class, 'Google_Service_YouTube_ThumbnailDetails');
