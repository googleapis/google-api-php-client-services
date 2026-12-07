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

namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GenaiVertexV1Voice;
use Google\Service\Aiplatform\GoogleLearningVertexApiInteractionsV1CreateVoiceRequest;
use Google\Service\Aiplatform\GoogleLearningVertexApiInteractionsV1DeleteVoiceResponse;
use Google\Service\Aiplatform\GoogleLearningVertexApiInteractionsV1ListVoicesResponse;

/**
 * The "voices" collection of methods.
 * Typical usage is:
 *  <code>
 *   $aiplatformService = new Google\Service\Aiplatform(...);
 *   $voices = $aiplatformService->projects_locations_voices;
 *  </code>
 */
class ProjectsLocationsVoices extends \Google\Service\Resource
{
  /**
   * Creates a custom voice from a natural-language prompt (`VOICE_TYPE_PROMPTED`)
   * or from reference and consent audio recordings (`VOICE_TYPE_REPLICATED`).
   * (voices.create)
   *
   * @param string $parent Required. The parent resource where this voice will be
   * created. Format: `projects/{project}/locations/{location}` Supported only by
   * the Vertex API.
   * @param GoogleLearningVertexApiInteractionsV1CreateVoiceRequest $postBody
   * @param array $optParams Optional parameters.
   * @return GenaiVertexV1Voice
   * @throws \Google\Service\Exception
   */
  public function create($parent, GoogleLearningVertexApiInteractionsV1CreateVoiceRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GenaiVertexV1Voice::class);
  }
  /**
   * Deletes a custom stored voice (`store = true`) by resource name. Prebuilt
   * catalog voices (`"prebuilt"`) cannot be deleted. (voices.delete)
   *
   * @param string $name Required. The resource name of the custom stored voice to
   * delete (for example, `voices/voice_abc123def456`).
   * @param array $optParams Optional parameters.
   * @return GoogleLearningVertexApiInteractionsV1DeleteVoiceResponse
   * @throws \Google\Service\Exception
   */
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleLearningVertexApiInteractionsV1DeleteVoiceResponse::class);
  }
  /**
   * Gets a custom stored voice (`store = true`) by resource name. Prebuilt
   * catalog voices (`VOICE_TYPE_PREBUILT`) can't be retrieved this way; list
   * voices instead. (voices.get)
   *
   * @param string $name Required. The resource name of the custom stored voice to
   * retrieve (for example, `voices/voice_abc123def456`).
   * @param array $optParams Optional parameters.
   * @return GenaiVertexV1Voice
   * @throws \Google\Service\Exception
   */
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GenaiVertexV1Voice::class);
  }
  /**
   * Lists custom stored voices owned by the caller as well as prebuilt system
   * voices from Google's voice catalog. (voices.listProjectsLocationsVoices)
   *
   * @param string $parent Required. The parent that owns this collection of
   * voices. Format: `projects/{project}/locations/{location}` Supported only by
   * the Vertex API.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string accent Optional. Filter by accent description (e.g.
   * "American", "British"). Case-insensitive exact match. If multiple values are
   * specified, matches voices with any of the specified accents (OR).
   * @opt_param string context Optional. Filter by intended context or domain
   * (e.g. "News, Commercial"). Case-insensitive exact match. If multiple values
   * are specified, matches voices with any of the specified contexts (OR).
   * @opt_param string gender Optional. Filter by gender presentation (e.g.
   * "female", "male", "neutral"). Case-insensitive exact match. If multiple
   * values are specified, matches voices with any of the specified genders (OR).
   * @opt_param string languageCode Optional. Filter by BCP-47 language code (e.g.
   * "en-US"). Case-insensitive exact match. If multiple values are specified,
   * matches voices with any of the specified language codes (OR).
   * @opt_param int pageSize Optional. The maximum number of voices to return per
   * page. The service may return fewer than this value. If unspecified, at most
   * 50 voices are returned. The maximum value is 1000; values above 1000 are
   * coerced to 1000.
   * @opt_param string pageToken A page token, received from a previous call to
   * list voices. Provide this to retrieve the subsequent page. When paginating,
   * all filter query parameters (`language_code`, `region_code`, `accent`,
   * `persona`, `context`, `gender`, `pitch`, `type`, and `search`) must match the
   * call that returned this token; otherwise the request fails with
   * `INVALID_ARGUMENT`. `page_size` may change between pages.
   * @opt_param string persona Optional. Filter by vocal persona (e.g. "Warm,
   * Friendly"). Case-insensitive exact match. If multiple values are specified,
   * matches voices with any of the specified personas (OR).
   * @opt_param string pitch Optional. Filter by vocal pitch. Accepts `"low"`,
   * `"medium"`, `"high"` (case-insensitive). If multiple values are specified,
   * matches voices with any of the specified pitches (OR).
   * @opt_param string regionCode Optional. Filter by ISO 3166-1 alpha-2 or UN
   * M.49 region code (e.g. "US", "001"). Case-insensitive exact match. If
   * multiple values are specified, matches voices with any of the specified
   * region codes (OR).
   * @opt_param string search Optional. Free-text substring search query matched
   * case-insensitively against both `display_name` and `description`. Maximum
   * 2048 bytes.
   * @opt_param string type Optional. Filter by voice type. Accepts `"prebuilt"`,
   * `"replicated"`, `"prompted"` (case-insensitive). If multiple values are
   * specified, matches voices with any of the specified types (OR).
   * @return GoogleLearningVertexApiInteractionsV1ListVoicesResponse
   * @throws \Google\Service\Exception
   */
  public function listProjectsLocationsVoices($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleLearningVertexApiInteractionsV1ListVoicesResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ProjectsLocationsVoices::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsVoices');
