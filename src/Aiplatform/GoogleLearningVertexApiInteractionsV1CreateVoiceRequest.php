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

namespace Google\Service\Aiplatform;

class GoogleLearningVertexApiInteractionsV1CreateVoiceRequest extends \Google\Model
{
  /**
   * Optional. Whether the created voice is persisted and managed by Google. *
   * When `true`, Google stores the voice and returns `Voice.id` (for example,
   * `voice_abc123def456`), which you can get, list, and delete, and reference
   * by ID in synthesis requests. Stored voices expire after 1 year of
   * inactivity; using a stored voice in speech synthesis or as a `base_voice`
   * when creating another voice extends its `expire_time`. Projects are subject
   * to a maximum active stored voice quota; exceeding the quota returns
   * `RESOURCE_EXHAUSTED`. * When `false` (default), the voice is not stored by
   * Google and `Voice.key` (for example, `voicekey_...`) is returned for
   * client-side storage and synthesis. Optional discovery metadata fields on
   * `voice` are not persisted or returned when `store` is `false`. * Required
   * to be `true` when `voice.type` is `"prompted"` (otherwise fails with
   * `INVALID_ARGUMENT`).
   *
   * @var bool
   */
  public $store;
  protected $voiceType = GenaiVertexV1Voice::class;
  protected $voiceDataType = '';

  /**
   * Optional. Whether the created voice is persisted and managed by Google. *
   * When `true`, Google stores the voice and returns `Voice.id` (for example,
   * `voice_abc123def456`), which you can get, list, and delete, and reference
   * by ID in synthesis requests. Stored voices expire after 1 year of
   * inactivity; using a stored voice in speech synthesis or as a `base_voice`
   * when creating another voice extends its `expire_time`. Projects are subject
   * to a maximum active stored voice quota; exceeding the quota returns
   * `RESOURCE_EXHAUSTED`. * When `false` (default), the voice is not stored by
   * Google and `Voice.key` (for example, `voicekey_...`) is returned for
   * client-side storage and synthesis. Optional discovery metadata fields on
   * `voice` are not persisted or returned when `store` is `false`. * Required
   * to be `true` when `voice.type` is `"prompted"` (otherwise fails with
   * `INVALID_ARGUMENT`).
   *
   * @param bool $store
   */
  public function setStore($store)
  {
    $this->store = $store;
  }
  /**
   * @return bool
   */
  public function getStore()
  {
    return $this->store;
  }
  /**
   * Required. The voice to create. `voice.model` is optional; if omitted, the
   * service selects the default voice creation model. Output-only fields on
   * `Voice` (`id`, `key`, `expire_time`, `usage`) are ignored if set.
   *
   * @param GenaiVertexV1Voice $voice
   */
  public function setVoice(GenaiVertexV1Voice $voice)
  {
    $this->voice = $voice;
  }
  /**
   * @return GenaiVertexV1Voice
   */
  public function getVoice()
  {
    return $this->voice;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleLearningVertexApiInteractionsV1CreateVoiceRequest::class, 'Google_Service_Aiplatform_GoogleLearningVertexApiInteractionsV1CreateVoiceRequest');
