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

use Google\Service\YouTube\Caption;
use Google\Service\YouTube\CaptionListResponse;

/**
 * The "captions" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $captions = $youtubeService->captions;
 *  </code>
 */
class Captions extends \Google\Service\Resource
{
  /**
   * Deletes a specified caption track. If successful, this method returns an HTTP
   * `204 No Content` response with an empty body. For method-specific error
   * responses, see [captions.delete errors](https://developers.google.com/youtube
   * /data/reference/rest/v3/errors#captions_youtube.captions.delete). For code
   * examples, see [captions.delete code snippets](https://developers.google.com/y
   * outube/data/code_samples/code_snippets?method=captions.delete).
   * (captions.delete)
   *
   * @param string $id Required. Identifies the caption track to delete, using the
   * `id` property from a `caption` resource.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOf ID of the Google+ Page for the channel that the
   * request is be on behalf of
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an authorized request. Indicates that the
   * request's authorization credentials identify a YouTube CMS user acting on
   * behalf of the specified content owner, allowing partners that manage multiple
   * channels to authenticate once and access data for linked channels.
   * @throws \Google\Service\Exception
   */
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  /**
   * Downloads a caption track. On success, the HTTP response body contains the
   * raw binary caption file (`Content-Type: application/octet-stream`) rather
   * than a JSON object. By default, the track is returned in its original format
   * (`sbv` for `ASR` tracks) unless `tfmt` is specified, and in its original
   * language unless `tlang` is specified. Calling this method requires permission
   * to edit the video's captions. For method-specific error responses, see
   * [captions.download errors](https://developers.google.com/youtube/data/referen
   * ce/rest/v3/errors#captions_youtube.captions.download). For code examples, see
   * [captions.download code snippets](https://developers.google.com/youtube/data/
   * code_samples/code_snippets?method=captions.download). (captions.download)
   *
   * @param string $id Required. Identifies the caption track to download, using
   * the `id` property from a `caption` resource.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOf ID of the Google+ Page for the channel that the
   * request is be on behalf of
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an authorized request. Indicates that the
   * request's authorization credentials identify a YouTube CMS user acting on
   * behalf of the specified content owner, allowing partners that manage multiple
   * channels to authenticate once and access data for linked channels.
   * @opt_param string tfmt Converts the caption track into a specific format. If
   * omitted, the track is returned in its original format (`sbv` for `ASR`
   * tracks). Supported values (case-insensitive) are `sbv` (SubViewer), `scc`
   * (Scenarist Closed Caption), `srt` (SubRip), `ttml` (Timed Text Markup
   * Language), and `vtt` (WebVTT).
   * @opt_param string tlang Specifies a supported [BCP-47](https://www.rfc-
   * editor.org/info/bcp47/) language tag to machine-translate the caption track
   * into that language.
   * @throws \Google\Service\Exception
   */
  public function download($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('download', [$params]);
  }
  /**
   * Uploads a caption track. This method requires a media upload. Send the
   * request to the upload URI; metadata-only requests to the metadata URI fail
   * with `400 contentRequired`. Uploaded files must include timing information
   * and conform to these constraints: * **Maximum file size:** 20 MiB (files over
   * 20 MiB up to the 100 MiB upload endpoint limit fail with `503 backendError`;
   * files over 100 MiB fail with `413 uploadTooLarge`) * **Accepted media MIME
   * types:** `text/xml`, `application/octet-stream`, `*` In the `Caption` request
   * body, specify values for `snippet.videoId`, `snippet.language`, and
   * `snippet.name` (up to 150 UTF-8 bytes). You can optionally set
   * `snippet.isDraft`. Setting any other `snippet` property fails with `400
   * invalidMetadata`. For method-specific error responses, see [captions.insert e
   * rrors](https://developers.google.com/youtube/data/reference/rest/v3/errors#ca
   * ptions_youtube.captions.insert). For code examples, see [captions.insert code
   * snippets](https://developers.google.com/youtube/data/code_samples/code_snippe
   * ts?method=captions.insert). (captions.insert)
   *
   * @param string|array $part Required. Specifies the `caption` resource parts
   * that the API response includes. Set the value to `snippet` (or `id,snippet`);
   * `snippet` is required because the request body includes the `snippet` object.
   * @param Caption $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOf ID of the Google+ Page for the channel that the
   * request is be on behalf of
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an authorized request. Indicates that the
   * request's authorization credentials identify a YouTube CMS user acting on
   * behalf of the specified content owner, allowing partners that manage multiple
   * channels to authenticate once and access data for linked channels.
   * @opt_param bool sync Deprecated: Auto-syncing through the API is no longer
   * supported; uploaded caption files must include timing information.
   * @return Caption
   * @throws \Google\Service\Exception
   */
  public function insert($part, Caption $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Caption::class);
  }
  /**
   * Returns a list of caption tracks that are associated with a specified video.
   * The API response doesn't contain the actual captions; call
   * `captions.download` to retrieve a caption track. Unauthenticated requests
   * (using an API key) can list servable, non-draft tracks on public videos.
   * Retrieving tracks for private or unlisted videos, or viewing draft or non-
   * servable tracks, requires OAuth 2.0 authorization by a user with access to
   * the video's captions (such as the video owner). Callers without that access
   * receive `404 videoNotFound` for private or unlisted videos, and draft or non-
   * servable tracks are omitted for public videos. For method-specific error
   * responses, see [captions.list errors](https://developers.google.com/youtube/d
   * ata/reference/rest/v3/errors#captions_youtube.captions.list). For code
   * examples, see [captions.list code snippets](https://developers.google.com/you
   * tube/data/code_samples/code_snippets?method=captions.list).
   * (captions.listCaptions)
   *
   * @param string|array $part Required. Specifies a comma-separated list of one
   * or more `caption` resource parts that the API response includes. Valid values
   * are `id` and `snippet`.
   * @param string $videoId Required. Specifies the YouTube video ID of the video
   * for which the API returns caption tracks.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string id Specifies one or more IDs identifying the `caption`
   * resources to retrieve. Each ID must identify a caption track associated with
   * the specified `videoId`.
   * @opt_param string onBehalfOf ID of the Google+ Page for the channel that the
   * request is on behalf of.
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an authorized request. Indicates that the
   * request's authorization credentials identify a YouTube CMS user acting on
   * behalf of the specified content owner, allowing partners that manage multiple
   * channels to authenticate once and access data for linked channels.
   * @return CaptionListResponse
   * @throws \Google\Service\Exception
   */
  public function listCaptions($part, $videoId, $optParams = [])
  {
    $params = ['part' => $part, 'videoId' => $videoId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CaptionListResponse::class);
  }
  /**
   * Updates a caption track. You can change the track's draft status, upload a
   * new caption file for the track, or both. When uploading a replacement caption
   * file, the file must include timing information and conform to these
   * constraints: * **Maximum file size:** 20 MiB (files over 20 MiB up to the 100
   * MiB upload endpoint limit fail with `503 backendError`; files over 100 MiB
   * fail with `413 uploadTooLarge`) * **Accepted media MIME types:** `text/xml`,
   * `application/octet-stream`, `*` In the `Caption` request body, specify `id`
   * to identify the track. Only `snippet.isDraft` is writable; other `snippet`
   * properties are ignored, and omitting `snippet.isDraft` preserves its existing
   * value. Uploading a replacement file for an automatic speech recognition
   * (`ASR`) track fails with `403 forbidden`. For method-specific error
   * responses, see [captions.update errors](https://developers.google.com/youtube
   * /data/reference/rest/v3/errors#captions_youtube.captions.update). For code
   * examples, see [captions.update code snippets](https://developers.google.com/y
   * outube/data/code_samples/code_snippets?method=captions.update).
   * (captions.update)
   *
   * @param string|array $part Required. Identifies both the properties that the
   * write operation sets and the properties that the API response includes. Set
   * the value to `snippet` (or `id,snippet`) whenever the request body includes
   * the `snippet` object, such as when updating `snippet.isDraft`; otherwise, the
   * request fails with `400 unexpectedPart`. If the body omits `snippet`, set the
   * value to `id`. Valid values are `id` and `snippet`.
   * @param Caption $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOf ID of the Google+ Page for the channel that the
   * request is on behalf of.
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an authorized request. Indicates that the
   * request's authorization credentials identify a YouTube CMS user acting on
   * behalf of the specified content owner, allowing partners that manage multiple
   * channels to authenticate once and access data for linked channels.
   * @opt_param bool sync Deprecated: Auto-syncing through the API is no longer
   * supported; uploaded caption files must include timing information.
   * @return Caption
   * @throws \Google\Service\Exception
   */
  public function update($part, Caption $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Caption::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Captions::class, 'Google_Service_YouTube_Resource_Captions');
