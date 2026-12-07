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

class GenaiVertexV1VoicePromptedVoice extends \Google\Model
{
  /**
   * Optional. The name or ID of an existing base voice to edit or remix. Use
   * the voice name for prebuilt voices (e.g., `Puck`) or the voice ID for
   * previously created voices (e.g., `voice_abc123`). This can be any prompted
   * or replicated voice that the user has access to. When present, `input`
   * describes relative alterations to make to the base voice.
   *
   * @var string
   */
  public $baseVoice;
  /**
   * Required. The natural-language prompt describing the desired voice, e.g. "A
   * deep, booming male voice of a massive evil ogre in his middle years."
   *
   * @var string
   */
  public $input;

  /**
   * Optional. The name or ID of an existing base voice to edit or remix. Use
   * the voice name for prebuilt voices (e.g., `Puck`) or the voice ID for
   * previously created voices (e.g., `voice_abc123`). This can be any prompted
   * or replicated voice that the user has access to. When present, `input`
   * describes relative alterations to make to the base voice.
   *
   * @param string $baseVoice
   */
  public function setBaseVoice($baseVoice)
  {
    $this->baseVoice = $baseVoice;
  }
  /**
   * @return string
   */
  public function getBaseVoice()
  {
    return $this->baseVoice;
  }
  /**
   * Required. The natural-language prompt describing the desired voice, e.g. "A
   * deep, booming male voice of a massive evil ogre in his middle years."
   *
   * @param string $input
   */
  public function setInput($input)
  {
    $this->input = $input;
  }
  /**
   * @return string
   */
  public function getInput()
  {
    return $this->input;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GenaiVertexV1VoicePromptedVoice::class, 'Google_Service_Aiplatform_GenaiVertexV1VoicePromptedVoice');
