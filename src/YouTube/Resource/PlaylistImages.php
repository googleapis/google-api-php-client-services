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

use Google\Service\YouTube\PlaylistImage;
use Google\Service\YouTube\PlaylistImageListResponse;

/**
 * The "playlistImages" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $playlistImages = $youtubeService->playlistImages;
 *  </code>
 */
class PlaylistImages extends \Google\Service\Resource
{
  /**
   * Deletes a playlist thumbnail image. Deleting images from podcast playlists
   * isn't supported (`403 forbidden`); undesignate the playlist as a podcast
   * before deleting its image. For method-specific error responses, see
   * [playlistImages.delete errors](https://developers.google.com/youtube/data/ref
   * erence/rest/v3/errors#playlistImages_youtube.playlistImages.delete).
   * (playlistImages.delete)
   *
   * @param array $optParams Optional parameters.
   *
   * @opt_param string id Required. Identifies the playlist image to delete, using
   * the `id` property returned by `playlistImages.list` or
   * `playlistImages.insert`.
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and access data for linked
   * channels.
   * @throws \Google\Service\Exception
   */
  public function delete($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  /**
   * Uploads a custom thumbnail image and adds it to a playlist. This method
   * requires a media upload to the upload URI
   * (`/upload/youtube/v3/playlistImages`); metadata-only requests fail. Uploaded
   * images must conform to these constraints: * **Maximum file size:** 50 MiB *
   * **Accepted aspect ratio:** 1:1 (square), within 5% tolerance * **Accepted
   * media MIME types:** `image/jpeg`, `image/png`, `application/octet-stream`
   * (decoded image must be JPEG or PNG) In the `PlaylistImage` request body,
   * specify `snippet.playlistId` and `snippet.type` (must be `hero`). Do not
   * specify `id`, `snippet.width`, or `snippet.height`, which fail with `400
   * invalidFieldSpecified`. If an image of that type already exists on the
   * playlist, the request fails with `409 imageTypeAlreadyExists`; call
   * `playlistImages.update` instead. The playlist's channel must be eligible for
   * custom thumbnails, or the request fails with `403 forbidden`. For method-
   * specific error responses, see [playlistImages.insert errors](https://develope
   * rs.google.com/youtube/data/reference/rest/v3/errors#playlistImages_youtube.pl
   * aylistImages.insert). (playlistImages.insert)
   *
   * @param PlaylistImage $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and access data for linked
   * channels.
   * @opt_param string onBehalfOfContentOwnerChannel Intended exclusively for
   * YouTube content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Specifies the YouTube channel ID of a channel managed by the content owner in
   * `onBehalfOfContentOwner`. This parameter is optional when
   * `onBehalfOfContentOwner` is set, and can only be used together with
   * `onBehalfOfContentOwner`. The authenticating CMS account and the specified
   * channel must both be linked to that content owner.
   * @opt_param string part Required. Specifies a comma-separated list of one or
   * more `playlistImage` resource properties that the API response includes. The
   * only supported value is `snippet`, which returns `snippet` and its child
   * properties.
   * @return PlaylistImage
   * @throws \Google\Service\Exception
   */
  public function insert(PlaylistImage $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], PlaylistImage::class);
  }
  /**
   * Returns a collection of playlist images that match the API request
   * parameters. Only standard playlists (`PL` prefix) are supported; other
   * playlist types fail with `400 playlistTypeUnsupported`. Unauthenticated
   * requests (using an API key) can list images for public playlists. Retrieving
   * images for private playlists requires OAuth 2.0 authorization; unauthorized
   * requests for private playlists return `404 notFound`. For method-specific
   * error responses, see [playlistImages.list errors](https://developers.google.c
   * om/youtube/data/reference/rest/v3/errors#playlistImages_youtube.playlistImage
   * s.list). (playlistImages.listPlaylistImages)
   *
   * @param array $optParams Optional parameters.
   *
   * @opt_param string maxResults Specifies the maximum number of items returned
   * in the result set. Acceptable values are `0` to `50`, inclusive. The default
   * value is `5`.
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and access data for linked
   * channels.
   * @opt_param string onBehalfOfContentOwnerChannel Intended exclusively for
   * YouTube content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Specifies the YouTube channel ID of a channel managed by the content owner in
   * `onBehalfOfContentOwner`. This parameter is optional when
   * `onBehalfOfContentOwner` is set, and can only be used together with
   * `onBehalfOfContentOwner`. The authenticating CMS account and the specified
   * channel must both be linked to that content owner.
   * @opt_param string pageToken The `pageToken` parameter identifies a specific
   * page in the result set that should be returned. In an API response, the
   * `nextPageToken` and `prevPageToken` properties identify other pages that
   * could be retrieved.
   * @opt_param string parent Required. Specifies the unique ID of the playlist
   * whose images to retrieve. Only standard playlists (`PL` prefix) are
   * supported.
   * @opt_param string part Required. Specifies a comma-separated list of one or
   * more `playlistImage` resource properties that the API response includes. The
   * only supported value is `snippet`, which returns `snippet` and its child
   * properties.
   * @return PlaylistImageListResponse
   * @throws \Google\Service\Exception
   */
  public function listPlaylistImages($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PlaylistImageListResponse::class);
  }
  /**
   * Updates the thumbnail image for an existing playlist. This method requires a
   * media upload to the upload URI (`/upload/youtube/v3/playlistImages`);
   * metadata-only requests fail. Uploaded images must conform to these
   * constraints: * **Maximum file size:** 50 MiB * **Accepted aspect ratio:** 1:1
   * (square), within 5% tolerance * **Accepted media MIME types:** `image/jpeg`,
   * `image/png`, `application/octet-stream` (decoded image must be JPEG or PNG)
   * In the `PlaylistImage` request body, specify `id` (the playlist image ID
   * returned by `playlistImages.list` or `playlistImages.insert`). Do not specify
   * `snippet` (fails with `400 snippetNotAllowed`) and do not pass a `part` query
   * parameter (fails with `400 unexpectedPart`). The image must already exist on
   * the playlist, or the request fails with `404 playlistImageNotFound`; call
   * `playlistImages.insert` to add a new image. The playlist's channel must be
   * eligible for custom thumbnails, or the request fails with `403 forbidden`.
   * For method-specific error responses, see [playlistImages.update errors](https
   * ://developers.google.com/youtube/data/reference/rest/v3/errors#playlistImages
   * _youtube.playlistImages.update). (playlistImages.update)
   *
   * @param PlaylistImage $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and access data for linked
   * channels.
   * @opt_param string part Unsupported on `playlistImages.update`. Passing `part`
   * fails with `400 unexpectedPart`.
   * @return PlaylistImage
   * @throws \Google\Service\Exception
   */
  public function update(PlaylistImage $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], PlaylistImage::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(PlaylistImages::class, 'Google_Service_YouTube_Resource_PlaylistImages');
