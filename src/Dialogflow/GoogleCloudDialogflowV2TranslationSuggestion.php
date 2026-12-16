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

namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2TranslationSuggestion extends \Google\Model
{
  protected $originalMessageType = GoogleCloudDialogflowV2MessageEntry::class;
  protected $originalMessageDataType = '';
  protected $translatedMessageType = GoogleCloudDialogflowV2MessageEntry::class;
  protected $translatedMessageDataType = '';

  /**
   * @param GoogleCloudDialogflowV2MessageEntry $originalMessage
   */
  public function setOriginalMessage(GoogleCloudDialogflowV2MessageEntry $originalMessage)
  {
    $this->originalMessage = $originalMessage;
  }
  /**
   * @return GoogleCloudDialogflowV2MessageEntry
   */
  public function getOriginalMessage()
  {
    return $this->originalMessage;
  }
  /**
   * @param GoogleCloudDialogflowV2MessageEntry $translatedMessage
   */
  public function setTranslatedMessage(GoogleCloudDialogflowV2MessageEntry $translatedMessage)
  {
    $this->translatedMessage = $translatedMessage;
  }
  /**
   * @return GoogleCloudDialogflowV2MessageEntry
   */
  public function getTranslatedMessage()
  {
    return $this->translatedMessage;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDialogflowV2TranslationSuggestion::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2TranslationSuggestion');
