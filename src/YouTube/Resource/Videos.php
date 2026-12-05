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

use Google\Service\YouTube\BatchGetStatsResponse;
use Google\Service\YouTube\Video;
use Google\Service\YouTube\VideoAbuseReport;
use Google\Service\YouTube\VideoGetRatingResponse;
use Google\Service\YouTube\VideoListResponse;

/**
 * The "videos" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $videos = $youtubeService->videos;
 *  </code>
 */
class Videos extends \Google\Service\Resource
{
  /**
   * Retrieves a batch of video statistics for the specified video IDs. This
   * method isn't atomic; invalid, missing, or inaccessible video IDs are omitted
   * from `items` rather than failing the batch. **Authorization:** Public video
   * queries work with an API key. OAuth 2.0 authorization is required for non-
   * public videos and `onBehalfOfContentOwner`. **Quota impact:** A call to this
   * method uses the dedicated Video Batch Get Stats quota bucket (`1` unit per
   * call, with default limits of `10,000` calls per day and `600` calls per
   * minute per project). For error responses, see [YouTube Data API
   * errors](https://developers.google.com/youtube/data/reference/rest/v3/errors).
   * (videos.batchGetStats)
   *
   * @param array $optParams Optional parameters.
   *
   * @opt_param string id Required. Specifies a comma-separated list (or repeated
   * query parameters) of YouTube video IDs. The number of IDs specified can't
   * exceed 50. Invalid or inaccessible video IDs are omitted from `items`.
   * @opt_param string onBehalfOfContentOwner Optional. Indicates that the
   * request's authorization credentials identify a YouTube CMS user who is acting
   * on behalf of the content owner specified in the parameter value. This
   * parameter can only be used in a properly authorized request and is intended
   * exclusively for YouTube content partners. It allows content owners that own
   * and manage multiple YouTube channels to authenticate once and access their
   * video and channel data without providing separate authentication credentials
   * for each individual channel. The CMS account that the user authenticates with
   * must be linked to the specified YouTube content owner.
   * @opt_param string part Required. Specifies a comma-separated list of one or
   * more `videoStat` resource properties that the API response includes. Valid
   * values are `contentDetails`, `id`, `snippet`, and `statistics`.
   * @return BatchGetStatsResponse
   * @throws \Google\Service\Exception
   */
  public function batchGetStats($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('batchGetStats', [$params], BatchGetStatsResponse::class);
  }
  /**
   * Deletes a YouTube video. If successful, this method returns an HTTP `204 No
   * Content` response with an empty body. For method-specific error responses,
   * see [videos.delete errors](https://developers.google.com/youtube/data/referen
   * ce/rest/v3/errors#videos_youtube.videos.delete). For code examples, see
   * [videos.delete code snippets](https://developers.google.com/youtube/data/code
   * _samples/code_snippets?method=videos.delete). (videos.delete)
   *
   * @param string $id Required. Specifies the YouTube video ID for the resource
   * that is being deleted.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner Indicates that the request's
   * authorization credentials identify a YouTube CMS user who is acting on behalf
   * of the content owner specified in the parameter value. This parameter can
   * only be used in a properly authorized request and is intended exclusively for
   * YouTube content partners. It allows content owners that own and manage
   * multiple YouTube channels to authenticate once and access their video and
   * channel data without providing separate authentication credentials for each
   * individual channel. The CMS account that the user authenticates with must be
   * linked to the specified YouTube content owner.
   * @throws \Google\Service\Exception
   */
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  /**
   * Retrieves the ratings that the authorized user gave to a list of specified
   * videos. For general error responses, see [General errors](https://developers.
   * google.com/youtube/data/reference/rest/v3/errors#general). For code examples,
   * see [videos.getRating code snippets](https://developers.google.com/youtube/da
   * ta/code_samples/code_snippets?method=videos.getRating). (videos.getRating)
   *
   * @param string|array $id Required. Specifies a comma-separated list (or
   * repeated query parameters) of up to 50 YouTube video IDs for which you are
   * retrieving rating data. Invalid video IDs are silently omitted from `items`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner *Note:* This parameter is intended
   * exclusively for YouTube content partners. The *onBehalfOfContentOwner*
   * parameter indicates that the request's authorization credentials identify a
   * YouTube CMS user who is acting on behalf of the content owner specified in
   * the parameter value. This parameter is intended for YouTube content partners
   * that own and manage many different YouTube channels. It allows content owners
   * to authenticate once and get access to all their video and channel data,
   * without having to provide authentication credentials for each individual
   * channel. The CMS account that the user authenticates with must be linked to
   * the specified YouTube content owner.
   * @return VideoGetRatingResponse
   * @throws \Google\Service\Exception
   */
  public function getRating($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('getRating', [$params], VideoGetRatingResponse::class);
  }
  /**
   * Uploads a video to YouTube and optionally sets the video's metadata. This
   * method requires a media upload using the Upload URI; metadata-only requests
   * fail with `400 badRequest`. Uploaded files must conform to these constraints:
   * * **Maximum file size:** `256 GiB` (about 275 GB) * **Accepted media MIME
   * types:** `video`, `application/octet-stream` Every part included in the
   * `Video` request body must also appear in the `part` query parameter. No
   * request body properties are required: omitted `snippet.title` defaults to the
   * `Slug` HTTP header or `"unknown"`, omitted `snippet.categoryId` uses the
   * default category, and omitted `status.privacyStatus` defaults to `public`.
   * Writable parts are `brandPartner`, `localizations`,
   * `paidProductPlacementDetails`, `recordingDetails`, `snippet`, and `status`.
   * Within those parts, fields marked `Output only.` on the [`Video`](https://dev
   * elopers.google.com/youtube/data/reference/rest/v3/videos#Video) resource
   * can't be set. **Quota impact:** A call to this method uses the dedicated
   * Video Uploads [quota
   * bucket](https://developers.google.com/youtube/data/determine_quota_cost) (`1`
   * unit per call, with default limits of `100` uploads per day and `100` per
   * minute per project). For method-specific error responses, see [videos.insert
   * errors](https://developers.google.com/youtube/data/reference/rest/v3/errors#v
   * ideos_youtube.videos.insert). For code examples, see [videos.insert code snip
   * pets](https://developers.google.com/youtube/data/code_samples/code_snippets?m
   * ethod=videos.insert). (videos.insert)
   *
   * @param string|array $part Required. Serves two purposes in this operation: it
   * identifies the properties that the write operation sets as well as the
   * properties that the API response includes. Accepted values are
   * `brandPartner`, `contentDetails`, `id`, `liveStreamingDetails`,
   * `localizations`, `paidProductPlacementDetails`, `player`, `recordingDetails`,
   * `snippet`, `statistics`, and `status`. Parts that don't contain writable
   * values (such as `statistics`) are still included in the API response when
   * specified. Passing `fileDetails`, `processingDetails`, `suggestions`, or
   * `topicDetails` returns `400 unexpectedPart`.
   * @param Video $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param bool autoLevels Should auto-levels be applied to the upload.
   * @opt_param bool notifySubscribers Indicates whether YouTube should notify
   * channel subscribers about the new video. Set to `true` (default) to notify
   * subscribers, or `false` to suppress notifications.
   * @opt_param string onBehalfOfContentOwner Indicates that the request's
   * authorization credentials identify a YouTube CMS user who is acting on behalf
   * of the content owner specified in the parameter value. This parameter can
   * only be used in a properly authorized request and is intended exclusively for
   * YouTube content partners. You must also specify
   * `onBehalfOfContentOwnerChannel` when using this parameter with
   * `videos.insert`. The CMS account that the user authenticates with must be
   * linked to the specified YouTube content owner.
   * @opt_param string onBehalfOfContentOwnerChannel Specifies the YouTube channel
   * ID of the channel to which a video is being added. This parameter can only be
   * used in a properly [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication)
   * and is intended exclusively for YouTube content partners. This parameter is
   * required when `onBehalfOfContentOwner` is set, and can only be used in
   * conjunction with that parameter. The request must be authorized using a CMS
   * account linked to the content owner specified by `onBehalfOfContentOwner`,
   * and the channel specified by `onBehalfOfContentOwnerChannel` must also be
   * linked to that content owner.
   * @opt_param bool stabilize Should stabilize be applied to the upload.
   * @return Video
   * @throws \Google\Service\Exception
   */
  public function insert($part, Video $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Video::class);
  }
  /**
   * Returns a list of videos that match the API request parameters.
   * **Authorization:** Public video queries using `id` or `chart` work with an
   * API key. OAuth 2.0 authorization is required for `myRating`, private videos,
   * the `brandPartner` part, owner-only parts (`fileDetails`,
   * `processingDetails`, and `suggestions`), and `onBehalfOfContentOwner`. For
   * method-specific error responses, see [videos.list errors](https://developers.
   * google.com/youtube/data/reference/rest/v3/errors#videos_youtube.videos.list).
   * For code examples, see [videos.list code snippets](https://developers.google.
   * com/youtube/data/code_samples/code_snippets?method=videos.list).
   * (videos.listVideos)
   *
   * @param string|array $part Required. Specifies a comma-separated list of one
   * or more `video` resource properties that the API response includes. Valid
   * values are `brandPartner`, `contentDetails`, `fileDetails`, `id`,
   * `liveStreamingDetails`, `localizations`, `paidProductPlacementDetails`,
   * `player`, `processingDetails`, `recordingDetails`, `snippet`, `statistics`,
   * `status`, `suggestions`, and `topicDetails`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string chart Identifies the chart that you want to retrieve.
   * Specify exactly one of `chart`, `id`, or `myRating`. Set to `mostPopular` to
   * return the most popular videos for the specified `regionCode` and
   * `videoCategoryId`.
   * @opt_param string hl Specifies the localization language for metadata in
   * `snippet.localized`. The value must be a language code from [`i18nLanguages.l
   * ist`](https://developers.google.com/youtube/data/reference/rest/v3/i18nLangua
   * ges/list) (for example, `en-GB` or `es-419`; see [`i18nLanguages`](https://de
   * velopers.google.com/youtube/data/reference/rest/v3/i18nLanguages)). Falls
   * back to default-language metadata if no localization exists.
   * @opt_param string id Specifies a comma-separated list of YouTube video IDs
   * (up to 50 IDs per request). Specify exactly one of `chart`, `id`, or
   * `myRating`. Invalid or inaccessible video IDs are omitted from `items`.
   * @opt_param string locale
   * @opt_param int maxHeight Specifies the maximum height in pixels of the
   * embedded player returned in the `player.embedHtml` property. Acceptable
   * values are 72 to 8192, inclusive. If both `maxWidth` and `maxHeight` are
   * specified, the embedded player might be shorter than `maxHeight` to preserve
   * the video's aspect ratio.
   * @opt_param string maxResults Specifies the maximum number of items returned
   * in the result set. Acceptable values are `1` to `50`, inclusive. The default
   * value is `5`. Supported with `myRating` and `chart`; ignored when using `id`.
   * @opt_param int maxWidth Specifies the maximum width in pixels of the embedded
   * player returned in the `player.embedHtml` property. Acceptable values are 72
   * to 8192, inclusive. If both `maxWidth` and `maxHeight` are specified, the
   * embedded player might be narrower than `maxWidth` to preserve the video's
   * aspect ratio.
   * @opt_param string myRating Returns videos rated `like` or `dislike` by the
   * authenticated user. Specify exactly one of `chart`, `id`, or `myRating`.
   * Requires OAuth 2.0 authorization. Setting this parameter to `none` skips the
   * rating lookup and returns an empty `items` list. Pagination stops at 1,000
   * videos even if `pageInfo.totalResults` is higher.
   * @opt_param string onBehalfOfContentOwner Indicates that the request's
   * authorization credentials identify a YouTube CMS user who is acting on behalf
   * of the content owner specified in the parameter value. This parameter can
   * only be used in a properly authorized request and is intended exclusively for
   * YouTube content partners. It allows content owners that own and manage
   * multiple YouTube channels to authenticate once and access their video and
   * channel data without providing separate authentication credentials for each
   * individual channel. The CMS account that the user authenticates with must be
   * linked to the specified YouTube content owner.
   * @opt_param string pageToken Identifies a specific page in the result set to
   * return. In an API response, `nextPageToken` and `prevPageToken` identify
   * other pages that can be retrieved. Supported with `myRating` and `chart`; not
   * supported with `id`.
   * @opt_param string regionCode Instructs the API to return a chart specific to
   * the specified ISO 3166-1 alpha-2 country code. Use only with `chart`; the
   * default value is `"US"`.
   * @opt_param string videoCategoryId Identifies the [video category](https://dev
   * elopers.google.com/youtube/data/reference/rest/v3/videoCategories) for which
   * the chart should be retrieved. Use only with `chart`; the default value is
   * `"0"`, which doesn't restrict the chart to a category.
   * @return VideoListResponse
   * @throws \Google\Service\Exception
   */
  public function listVideos($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], VideoListResponse::class);
  }
  /**
   * Adds a like or dislike rating to a video or removes a rating from a video.
   * Rating a video through the API doesn't affect the video's public like or
   * dislike count; it records the authenticated user's personal rating and
   * updates the user's Likes playlist. If successful, this method returns an HTTP
   * `204 No Content` response with an empty body. For method-specific error
   * responses, see [videos.rate errors](https://developers.google.com/youtube/dat
   * a/reference/rest/v3/errors#videos_youtube.videos.rate). For code examples,
   * see [videos.rate code snippets](https://developers.google.com/youtube/data/co
   * de_samples/code_snippets?method=videos.rate). (videos.rate)
   *
   * @param string $id Required. Specifies the YouTube video ID of the video that
   * is being rated or having its rating removed.
   * @param string $rating Required. Specifies the rating to record: `like` or
   * `dislike` to set a rating, or `none` to remove any rating the authenticated
   * user previously set for the video.
   * @param array $optParams Optional parameters.
   * @throws \Google\Service\Exception
   */
  public function rate($id, $rating, $optParams = [])
  {
    $params = ['id' => $id, 'rating' => $rating];
    $params = array_merge($params, $optParams);
    return $this->call('rate', [$params]);
  }
  /**
   * Reports a video for containing abusive content. If successful, this method
   * returns an HTTP `204 No Content` response with an empty body. For method-
   * specific error responses, see [videos.reportAbuse errors](https://developers.
   * google.com/youtube/data/reference/rest/v3/errors#videos_youtube.videos.report
   * Abuse). (videos.reportAbuse)
   *
   * @param VideoAbuseReport $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner *Note:* This parameter is intended
   * exclusively for YouTube content partners. The *onBehalfOfContentOwner*
   * parameter indicates that the request's authorization credentials identify a
   * YouTube CMS user who is acting on behalf of the content owner specified in
   * the parameter value. This parameter is intended for YouTube content partners
   * that own and manage many different YouTube channels. It allows content owners
   * to authenticate once and get access to all their video and channel data,
   * without having to provide authentication credentials for each individual
   * channel. The CMS account that the user authenticates with must be linked to
   * the specified YouTube content owner.
   * @throws \Google\Service\Exception
   */
  public function reportAbuse(VideoAbuseReport $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('reportAbuse', [$params]);
  }
  /**
   * Updates a video's metadata. In the `Video` request body, `id` is required,
   * and every part included in the body must also appear in the `part` query
   * parameter. When `part` includes `snippet` and `snippet` is updated, both
   * `snippet.title` and `snippet.categoryId` are required. Updating
   * `snippet.title` is blocked while a Title Test & Compare experiment is active.
   * Writable parts are `brandPartner`, `localizations`,
   * `paidProductPlacementDetails`, `recordingDetails`, `snippet`, and `status`.
   * Within those parts, fields marked `Output only.` on the [`Video`](https://dev
   * elopers.google.com/youtube/data/reference/rest/v3/videos#Video) resource
   * can't be set. When updating a part, omitted properties such as
   * `snippet.description` and `snippet.tags` are cleared,
   * `snippet.defaultAudioLanguage` resets to `"en-US"`, `status.embeddable` and
   * `status.publicStatsViewable` reset to `false`, `status.license` resets to
   * `youtube`, and including `brandPartner` in `part` with an empty or omitted
   * `brandPartner` object removes an existing brand partner link. Omitting
   * `status.privacyStatus`, `status.selfDeclaredMadeForKids`,
   * `status.containsSyntheticMedia`, `snippet.defaultLanguage`, or
   * `recordingDetails.recordingDate` preserves the existing value, except that
   * updating `status` on forced-private or members-only videos requires sending
   * the current `status.privacyStatus` value to avoid a `403
   * forbiddenPrivacySetting` error. For method-specific error responses, see
   * [videos.update errors](https://developers.google.com/youtube/data/reference/r
   * est/v3/errors#videos_youtube.videos.update). For code examples, see
   * [videos.update code snippets](https://developers.google.com/youtube/data/code
   * _samples/code_snippets?method=videos.update). (videos.update)
   *
   * @param string|array $part Required. Serves two purposes in this operation: it
   * identifies the properties that the write operation sets as well as the
   * properties that the API response includes. Valid values are `brandPartner`,
   * `contentDetails`, `fileDetails`, `id`, `liveStreamingDetails`,
   * `localizations`, `paidProductPlacementDetails`, `player`,
   * `processingDetails`, `recordingDetails`, `snippet`, `statistics`, `status`,
   * `suggestions`, and `topicDetails`. When updating a writable part, omitted
   * properties are cleared or reset to their defaults except for the preserved
   * fields listed in the method description (including the `status.privacyStatus`
   * requirement for forced-private and members-only videos). Parts that don't
   * contain writable values (such as `statistics`) are still included in the API
   * response when specified.
   * @param Video $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner Indicates that the request's
   * authorization credentials identify a YouTube CMS user who is acting on behalf
   * of the content owner specified in the parameter value. This parameter can
   * only be used in a properly authorized request and is intended exclusively for
   * YouTube content partners. It allows content owners that own and manage
   * multiple YouTube channels to authenticate once and access their video and
   * channel data without providing separate authentication credentials for each
   * individual channel. The CMS account that the user authenticates with must be
   * linked to the specified YouTube content owner.
   * @return Video
   * @throws \Google\Service\Exception
   */
  public function update($part, Video $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Video::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Videos::class, 'Google_Service_YouTube_Resource_Videos');
