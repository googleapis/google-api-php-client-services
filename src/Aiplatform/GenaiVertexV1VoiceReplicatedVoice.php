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

class GenaiVertexV1VoiceReplicatedVoice extends \Google\Model
{
  protected $consentAudioType = GenaiVertexV1AudioData::class;
  protected $consentAudioDataType = '';
  protected $sourceAudioType = GenaiVertexV1AudioData::class;
  protected $sourceAudioDataType = '';

  /**
   * Required. Audio recording of the same speaker reading the required consent
   * phrase, confirming authorization to replicate the voice.
   *
   * @param GenaiVertexV1AudioData $consentAudio
   */
  public function setConsentAudio(GenaiVertexV1AudioData $consentAudio)
  {
    $this->consentAudio = $consentAudio;
  }
  /**
   * @return GenaiVertexV1AudioData
   */
  public function getConsentAudio()
  {
    return $this->consentAudio;
  }
  /**
   * Required. The reference audio sample of the speaker's voice to replicate.
   * Must be an unmodified recording of an adult human voice.
   *
   * @param GenaiVertexV1AudioData $sourceAudio
   */
  public function setSourceAudio(GenaiVertexV1AudioData $sourceAudio)
  {
    $this->sourceAudio = $sourceAudio;
  }
  /**
   * @return GenaiVertexV1AudioData
   */
  public function getSourceAudio()
  {
    return $this->sourceAudio;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GenaiVertexV1VoiceReplicatedVoice::class, 'Google_Service_Aiplatform_GenaiVertexV1VoiceReplicatedVoice');
