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

namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\ThumbnailSetResponse;

/**
 * The "thumbnails" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $thumbnails = $youtubeService->thumbnails;
 *  </code>
 */
class Thumbnails extends \Google\Service\Resource
{
  /**
   * Uploads a custom video thumbnail to YouTube and sets it for a video,
   * including YouTube Shorts. When uploading a custom thumbnail for a YouTube
   * Short, call this method only after the video finishes processing (when [`proc
   * essingDetails.processingStatus`](https://developers.google.com/youtube/data/r
   * eference/rest/v3/videos#Video.FIELDS.processing_details) is `succeeded`). If
   * called before video processing is complete, the custom thumbnail might not be
   * applied to the Short. This method requires a media upload: send the raw
   * binary image data as the media payload to the `/upload` URI. No JSON metadata
   * body (`ThumbnailDetails`) is accepted; the empty **Request body** section
   * applies only to JSON metadata, not the binary media upload. Uploaded files
   * must meet the following requirements: * **Maximum file size:** 50 MiB (2 MiB
   * for `Movies` category videos; minimum 4 bytes). Uploads larger than 50 MiB
   * return HTTP 413 `uploadTooLarge`; uploads smaller than 4 bytes or larger than
   * 2 MiB for `Movies` videos return HTTP 400 `invalidImage`. * **Accepted media
   * MIME types:** `image/jpeg`, `image/png`, `application/octet-stream` For
   * method-specific error responses, see [thumbnails.set errors](https://develope
   * rs.google.com/youtube/data/reference/rest/v3/errors#thumbnails_youtube.thumbn
   * ails.set). For code examples, see [thumbnails.set code snippets](https://deve
   * lopers.google.com/youtube/data/code_samples/code_snippets?method=thumbnails.s
   * et). (thumbnails.set)
   *
   * @param string $videoId Required. The `videoId` parameter specifies a YouTube
   * video ID for which the custom video thumbnail is being provided.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner This parameter is intended
   * exclusively for YouTube content partners. The `onBehalfOfContentOwner`
   * parameter indicates that the request's authorization credentials identify a
   * YouTube CMS user who is acting on behalf of the content owner specified in
   * the parameter value. This parameter is intended for YouTube content partners
   * that own and manage many different YouTube channels. It allows content owners
   * to authenticate once and get access to all their video and channel data,
   * without having to provide authentication credentials for each individual
   * channel. The CMS account that the user authenticates with must be linked to
   * the specified YouTube content owner.
   * @return ThumbnailSetResponse
   * @throws \Google\Service\Exception
   */
  public function set($videoId, $optParams = [])
  {
    $params = ['videoId' => $videoId];
    $params = array_merge($params, $optParams);
    return $this->call('set', [$params], ThumbnailSetResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Thumbnails::class, 'Google_Service_YouTube_Resource_Thumbnails');
