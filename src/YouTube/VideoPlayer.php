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

class VideoPlayer extends \Google\Model
{
  /**
   * The height of the embedded player returned in `player.embedHtml`. Returned
   * only if the request specifies [`maxHeight`](https://developers.google.com/y
   * outube/data/reference/rest/v3/videos/list#body.QUERY_PARAMETERS.max_height)
   * or [`maxWidth`](https://developers.google.com/youtube/data/reference/rest/v
   * 3/videos/list#body.QUERY_PARAMETERS.max_width) in [`videos.list`](https://d
   * evelopers.google.com/youtube/data/reference/rest/v3/videos/list) and the
   * video's aspect ratio is known.
   *
   * @var string
   */
  public $embedHeight;
  /**
   * An `` tag that embeds a player that plays the video. * If the request
   * specifies [`maxHeight`](https://developers.google.com/youtube/data/referenc
   * e/rest/v3/videos/list#body.QUERY_PARAMETERS.max_height) or [`maxWidth`](htt
   * ps://developers.google.com/youtube/data/reference/rest/v3/videos/list#body.
   * QUERY_PARAMETERS.max_width) in [`videos.list`](https://developers.google.co
   * m/youtube/data/reference/rest/v3/videos/list), the embedded player scales
   * proportionally to fit within those dimensions. * If the video's aspect
   * ratio is unknown, the embedded player defaults to a 4:3 format.
   *
   * @var string
   */
  public $embedHtml;
  /**
   * The width of the embedded player returned in `player.embedHtml`. Returned
   * only if the request specifies [`maxHeight`](https://developers.google.com/y
   * outube/data/reference/rest/v3/videos/list#body.QUERY_PARAMETERS.max_height)
   * or [`maxWidth`](https://developers.google.com/youtube/data/reference/rest/v
   * 3/videos/list#body.QUERY_PARAMETERS.max_width) in [`videos.list`](https://d
   * evelopers.google.com/youtube/data/reference/rest/v3/videos/list) and the
   * video's aspect ratio is known.
   *
   * @var string
   */
  public $embedWidth;

  /**
   * The height of the embedded player returned in `player.embedHtml`. Returned
   * only if the request specifies [`maxHeight`](https://developers.google.com/y
   * outube/data/reference/rest/v3/videos/list#body.QUERY_PARAMETERS.max_height)
   * or [`maxWidth`](https://developers.google.com/youtube/data/reference/rest/v
   * 3/videos/list#body.QUERY_PARAMETERS.max_width) in [`videos.list`](https://d
   * evelopers.google.com/youtube/data/reference/rest/v3/videos/list) and the
   * video's aspect ratio is known.
   *
   * @param string $embedHeight
   */
  public function setEmbedHeight($embedHeight)
  {
    $this->embedHeight = $embedHeight;
  }
  /**
   * @return string
   */
  public function getEmbedHeight()
  {
    return $this->embedHeight;
  }
  /**
   * An `` tag that embeds a player that plays the video. * If the request
   * specifies [`maxHeight`](https://developers.google.com/youtube/data/referenc
   * e/rest/v3/videos/list#body.QUERY_PARAMETERS.max_height) or [`maxWidth`](htt
   * ps://developers.google.com/youtube/data/reference/rest/v3/videos/list#body.
   * QUERY_PARAMETERS.max_width) in [`videos.list`](https://developers.google.co
   * m/youtube/data/reference/rest/v3/videos/list), the embedded player scales
   * proportionally to fit within those dimensions. * If the video's aspect
   * ratio is unknown, the embedded player defaults to a 4:3 format.
   *
   * @param string $embedHtml
   */
  public function setEmbedHtml($embedHtml)
  {
    $this->embedHtml = $embedHtml;
  }
  /**
   * @return string
   */
  public function getEmbedHtml()
  {
    return $this->embedHtml;
  }
  /**
   * The width of the embedded player returned in `player.embedHtml`. Returned
   * only if the request specifies [`maxHeight`](https://developers.google.com/y
   * outube/data/reference/rest/v3/videos/list#body.QUERY_PARAMETERS.max_height)
   * or [`maxWidth`](https://developers.google.com/youtube/data/reference/rest/v
   * 3/videos/list#body.QUERY_PARAMETERS.max_width) in [`videos.list`](https://d
   * evelopers.google.com/youtube/data/reference/rest/v3/videos/list) and the
   * video's aspect ratio is known.
   *
   * @param string $embedWidth
   */
  public function setEmbedWidth($embedWidth)
  {
    $this->embedWidth = $embedWidth;
  }
  /**
   * @return string
   */
  public function getEmbedWidth()
  {
    return $this->embedWidth;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(VideoPlayer::class, 'Google_Service_YouTube_VideoPlayer');
