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

class GenaiVertexV1Voice extends \Google\Model
{
  /**
   * Pitch is unspecified.
   */
  public const PITCH_PITCH_UNSPECIFIED = 'PITCH_UNSPECIFIED';
  /**
   * Lower pitch voice.
   */
  public const PITCH_PITCH_LOW = 'PITCH_LOW';
  /**
   * Medium pitch voice.
   */
  public const PITCH_PITCH_MEDIUM = 'PITCH_MEDIUM';
  /**
   * Higher pitch voice.
   */
  public const PITCH_PITCH_HIGH = 'PITCH_HIGH';
  /**
   * Default value. This value is unused and must not be specified.
   */
  public const TYPE_VOICE_TYPE_UNSPECIFIED = 'VOICE_TYPE_UNSPECIFIED';
  /**
   * A custom voice replicated from a reference audio sample and speaker consent
   * recording.
   */
  public const TYPE_VOICE_TYPE_REPLICATED = 'VOICE_TYPE_REPLICATED';
  /**
   * A custom voice generated from a natural-language text prompt (optionally
   * editing or remixing a `base_voice`).
   */
  public const TYPE_VOICE_TYPE_PROMPTED = 'VOICE_TYPE_PROMPTED';
  /**
   * A built-in system voice from Google's voice catalog (e.g., `Puck`,
   * `Charon`). Returned in responses; cannot be specified as the type when
   * creating a voice.
   */
  public const TYPE_VOICE_TYPE_PREBUILT = 'VOICE_TYPE_PREBUILT';
  /**
   * Optional. Regional accent descriptor (e.g. "American", "British").
   *
   * @var string
   */
  public $accent;
  /**
   * Optional. Optimal usage context or domain (e.g. "Conversational",
   * "Audiobook", "News").
   *
   * @var string
   */
  public $context;
  /**
   * Optional. Descriptive summary of vocal timbre, personality, and tone.
   *
   * @var string
   */
  public $description;
  /**
   * Optional. User-provided display name for a stored voice (`store = true`),
   * or the catalog name for a prebuilt voice.
   *
   * @var string
   */
  public $displayName;
  /**
   * Output only. The timestamp at which a custom stored voice (`store = true`)
   * or replicated voice key (`store = false`) expires. For custom stored voices
   * (`store = true`), this expiration time is extended when the voice is used
   * for speech synthesis or as a `base_voice` when creating another voice.
   * Unset for prebuilt catalog voices (`"prebuilt"`), which do not expire.
   *
   * @var string
   */
  public $expireTime;
  /**
   * Optional. Perceived voice gender presentation (e.g. "female", "male",
   * "neutral").
   *
   * @var string
   */
  public $gender;
  /**
   * Output only. The unique identifier of the voice. * For Google-managed
   * custom voices (`store = true`), this is a generated ID with prefix `voice_`
   * (for example, `voice_abc123def456`). Pass `voices/{id}` as the `name` when
   * getting or deleting the voice, and pass `{id}` directly to
   * `SpeechConfig.voice_config.voice` (or `SpeechConfig.voice`) during speech
   * synthesis. * For prebuilt catalog voices (`"prebuilt"` returned when
   * listing voices), this is the speaker name (for example, `Puck` or
   * `Charon`). * Unset when the voice is created with `store = false`.
   *
   * @var string
   */
  public $id;
  /**
   * Output only. The client-managed voice replication key (with prefix
   * `voicekey_`). Returned only when creating a voice with `type`
   * `"replicated"` and `store` `false`. Pass this key to
   * `SpeechConfig.voice_config.voice` (or `SpeechConfig.voice`) during speech
   * synthesis.
   *
   * @var string
   */
  public $key;
  /**
   * Optional. Primary BCP-47 language tag (e.g. "en-US", "fr-FR").
   *
   * @var string
   */
  public $languageCode;
  /**
   * Optional. The model used to design or replicate the voice. If omitted when
   * creating a voice, defaults to the latest supported voice design model.
   * Returned when creating, getting, or listing custom voices (`"prompted"` and
   * `"replicated"`); unset for `"prebuilt"` voices. Created voices can be
   * synthesized across any supported TTS synthesis model.
   *
   * @var string
   */
  public $model;
  /**
   * Optional. Intended persona or character archetype (e.g. "Warm, Friendly",
   * "Narrator").
   *
   * @var string
   */
  public $persona;
  /**
   * Optional. Voice pitch classification.
   *
   * @var string
   */
  public $pitch;
  protected $promptedType = GenaiVertexV1VoicePromptedVoice::class;
  protected $promptedDataType = '';
  /**
   * Optional. ISO 3166-1 alpha-2 or UN M.49 geographic region code (e.g. "US",
   * "GB", "001").
   *
   * @var string
   */
  public $regionCode;
  protected $replicatedType = GenaiVertexV1VoiceReplicatedVoice::class;
  protected $replicatedDataType = '';
  protected $sampleAudioType = GenaiVertexV1AudioData::class;
  protected $sampleAudioDataType = '';
  /**
   * Required. The type of the voice. When creating a voice, must be
   * `"replicated"` or `"prompted"`. When listing voices, may also be
   * `"prebuilt"`.
   *
   * @var string
   */
  public $type;
  protected $usageType = GenaiVertexV1InteractionUsage::class;
  protected $usageDataType = '';

  /**
   * Optional. Regional accent descriptor (e.g. "American", "British").
   *
   * @param string $accent
   */
  public function setAccent($accent)
  {
    $this->accent = $accent;
  }
  /**
   * @return string
   */
  public function getAccent()
  {
    return $this->accent;
  }
  /**
   * Optional. Optimal usage context or domain (e.g. "Conversational",
   * "Audiobook", "News").
   *
   * @param string $context
   */
  public function setContext($context)
  {
    $this->context = $context;
  }
  /**
   * @return string
   */
  public function getContext()
  {
    return $this->context;
  }
  /**
   * Optional. Descriptive summary of vocal timbre, personality, and tone.
   *
   * @param string $description
   */
  public function setDescription($description)
  {
    $this->description = $description;
  }
  /**
   * @return string
   */
  public function getDescription()
  {
    return $this->description;
  }
  /**
   * Optional. User-provided display name for a stored voice (`store = true`),
   * or the catalog name for a prebuilt voice.
   *
   * @param string $displayName
   */
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  /**
   * @return string
   */
  public function getDisplayName()
  {
    return $this->displayName;
  }
  /**
   * Output only. The timestamp at which a custom stored voice (`store = true`)
   * or replicated voice key (`store = false`) expires. For custom stored voices
   * (`store = true`), this expiration time is extended when the voice is used
   * for speech synthesis or as a `base_voice` when creating another voice.
   * Unset for prebuilt catalog voices (`"prebuilt"`), which do not expire.
   *
   * @param string $expireTime
   */
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  /**
   * @return string
   */
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  /**
   * Optional. Perceived voice gender presentation (e.g. "female", "male",
   * "neutral").
   *
   * @param string $gender
   */
  public function setGender($gender)
  {
    $this->gender = $gender;
  }
  /**
   * @return string
   */
  public function getGender()
  {
    return $this->gender;
  }
  /**
   * Output only. The unique identifier of the voice. * For Google-managed
   * custom voices (`store = true`), this is a generated ID with prefix `voice_`
   * (for example, `voice_abc123def456`). Pass `voices/{id}` as the `name` when
   * getting or deleting the voice, and pass `{id}` directly to
   * `SpeechConfig.voice_config.voice` (or `SpeechConfig.voice`) during speech
   * synthesis. * For prebuilt catalog voices (`"prebuilt"` returned when
   * listing voices), this is the speaker name (for example, `Puck` or
   * `Charon`). * Unset when the voice is created with `store = false`.
   *
   * @param string $id
   */
  public function setId($id)
  {
    $this->id = $id;
  }
  /**
   * @return string
   */
  public function getId()
  {
    return $this->id;
  }
  /**
   * Output only. The client-managed voice replication key (with prefix
   * `voicekey_`). Returned only when creating a voice with `type`
   * `"replicated"` and `store` `false`. Pass this key to
   * `SpeechConfig.voice_config.voice` (or `SpeechConfig.voice`) during speech
   * synthesis.
   *
   * @param string $key
   */
  public function setKey($key)
  {
    $this->key = $key;
  }
  /**
   * @return string
   */
  public function getKey()
  {
    return $this->key;
  }
  /**
   * Optional. Primary BCP-47 language tag (e.g. "en-US", "fr-FR").
   *
   * @param string $languageCode
   */
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  /**
   * @return string
   */
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  /**
   * Optional. The model used to design or replicate the voice. If omitted when
   * creating a voice, defaults to the latest supported voice design model.
   * Returned when creating, getting, or listing custom voices (`"prompted"` and
   * `"replicated"`); unset for `"prebuilt"` voices. Created voices can be
   * synthesized across any supported TTS synthesis model.
   *
   * @param string $model
   */
  public function setModel($model)
  {
    $this->model = $model;
  }
  /**
   * @return string
   */
  public function getModel()
  {
    return $this->model;
  }
  /**
   * Optional. Intended persona or character archetype (e.g. "Warm, Friendly",
   * "Narrator").
   *
   * @param string $persona
   */
  public function setPersona($persona)
  {
    $this->persona = $persona;
  }
  /**
   * @return string
   */
  public function getPersona()
  {
    return $this->persona;
  }
  /**
   * Optional. Voice pitch classification.
   *
   * Accepted values: PITCH_UNSPECIFIED, PITCH_LOW, PITCH_MEDIUM, PITCH_HIGH
   *
   * @param self::PITCH_* $pitch
   */
  public function setPitch($pitch)
  {
    $this->pitch = $pitch;
  }
  /**
   * @return self::PITCH_*
   */
  public function getPitch()
  {
    return $this->pitch;
  }
  /**
   * Parameters for prompted voice generation. Required when creating a voice
   * with `type` `"prompted"`. Returned when creating, getting, or listing
   * prompted voices.
   *
   * @param GenaiVertexV1VoicePromptedVoice $prompted
   */
  public function setPrompted(GenaiVertexV1VoicePromptedVoice $prompted)
  {
    $this->prompted = $prompted;
  }
  /**
   * @return GenaiVertexV1VoicePromptedVoice
   */
  public function getPrompted()
  {
    return $this->prompted;
  }
  /**
   * Optional. ISO 3166-1 alpha-2 or UN M.49 geographic region code (e.g. "US",
   * "GB", "001").
   *
   * @param string $regionCode
   */
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  /**
   * @return string
   */
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  /**
   * Input only. Parameters for replicated voice generation. Required on input
   * when `type` is `"replicated"`. Not returned in responses.
   *
   * @param GenaiVertexV1VoiceReplicatedVoice $replicated
   */
  public function setReplicated(GenaiVertexV1VoiceReplicatedVoice $replicated)
  {
    $this->replicated = $replicated;
  }
  /**
   * @return GenaiVertexV1VoiceReplicatedVoice
   */
  public function getReplicated()
  {
    return $this->replicated;
  }
  /**
   * Output only. Sample audio (synthesizer prompt audio) generated for a
   * prompted voice. Populated only when creating or getting a voice with `type`
   * `"prompted"`; unset when listing voices and for `"replicated"` or
   * `"prebuilt"` voices.
   *
   * @param GenaiVertexV1AudioData $sampleAudio
   */
  public function setSampleAudio(GenaiVertexV1AudioData $sampleAudio)
  {
    $this->sampleAudio = $sampleAudio;
  }
  /**
   * @return GenaiVertexV1AudioData
   */
  public function getSampleAudio()
  {
    return $this->sampleAudio;
  }
  /**
   * Required. The type of the voice. When creating a voice, must be
   * `"replicated"` or `"prompted"`. When listing voices, may also be
   * `"prebuilt"`.
   *
   * Accepted values: VOICE_TYPE_UNSPECIFIED, VOICE_TYPE_REPLICATED,
   * VOICE_TYPE_PROMPTED, VOICE_TYPE_PREBUILT
   *
   * @param self::TYPE_* $type
   */
  public function setType($type)
  {
    $this->type = $type;
  }
  /**
   * @return self::TYPE_*
   */
  public function getType()
  {
    return $this->type;
  }
  /**
   * Output only. Token usage statistics for the voice creation request.
   * Populated only in the response when creating a voice with `type`
   * `"prompted"`; unset for `"replicated"` and when getting or listing voices.
   *
   * @param GenaiVertexV1InteractionUsage $usage
   */
  public function setUsage(GenaiVertexV1InteractionUsage $usage)
  {
    $this->usage = $usage;
  }
  /**
   * @return GenaiVertexV1InteractionUsage
   */
  public function getUsage()
  {
    return $this->usage;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GenaiVertexV1Voice::class, 'Google_Service_Aiplatform_GenaiVertexV1Voice');
