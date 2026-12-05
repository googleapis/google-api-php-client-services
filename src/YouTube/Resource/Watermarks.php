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

use Google\Service\YouTube\InvideoBranding;

/**
 * The "watermarks" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $watermarks = $youtubeService->watermarks;
 *  </code>
 */
class Watermarks extends \Google\Service\Resource
{
  /**
   * Uploads a watermark image to YouTube and sets it for a channel. Every request
   * must include both an uploaded image and an `InvideoBranding` JSON request
   * body (`timing` is required), sent to the upload URI
   * (`/upload/youtube/v3/watermarks/set`). Requests sent to the metadata-only URI
   * without image media fail. Uploaded images must meet the following
   * requirements: * **Aspect ratio:** Square (1:1) * **Dimensions:** 150x150
   * pixels to 1920x1920 pixels * **Maximum file size:** 1 MiB (uploads between 1
   * MiB and 10 MiB are rejected with HTTP 400 `badRequest`; uploads over 10 MiB
   * fail with HTTP 413 `uploadTooLarge`) * **Accepted media MIME types:**
   * `image/jpeg`, `image/png`, `application/octet-stream` If successful, this
   * method returns an HTTP `204 No Content` response with an empty body. For
   * method-specific error responses, see [watermarks.set errors](https://develope
   * rs.google.com/youtube/data/reference/rest/v3/errors#watermarks_youtube.waterm
   * arks.set). (watermarks.set)
   *
   * @param string $channelId Required. Specifies the YouTube channel ID for which
   * the watermark is being provided. The authenticated user must have write
   * permission on the specified channel.
   * @param InvideoBranding $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and manage linked channels
   * without authenticating separately for each channel. The authenticating CMS
   * account must be linked to the specified YouTube content owner.
   * @throws \Google\Service\Exception
   */
  public function set($channelId, InvideoBranding $postBody, $optParams = [])
  {
    $params = ['channelId' => $channelId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('set', [$params]);
  }
  /**
   * Deletes a channel's API-configured watermark image. This method only removes
   * a watermark configured through the YouTube Data API; it does not remove a
   * watermark set in YouTube Studio. If successful, this method returns an HTTP
   * `204 No Content` response with an empty body. Calling this method for a
   * channel without an API-configured watermark returns HTTP 404 `notFound`. For
   * method-specific error responses, see [watermarks.unset errors](https://develo
   * pers.google.com/youtube/data/reference/rest/v3/errors#watermarks_youtube.wate
   * rmarks.unset). (watermarks.unsetWatermarks)
   *
   * @param string $channelId Required. Specifies the YouTube channel ID for which
   * the watermark is being removed. The authenticated user must have write
   * permission on the specified channel.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and manage linked channels
   * without authenticating separately for each channel. The authenticating CMS
   * account must be linked to the specified YouTube content owner.
   * @throws \Google\Service\Exception
   */
  public function unsetWatermarks($channelId, $optParams = [])
  {
    $params = ['channelId' => $channelId];
    $params = array_merge($params, $optParams);
    return $this->call('unset', [$params]);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Watermarks::class, 'Google_Service_YouTube_Resource_Watermarks');
