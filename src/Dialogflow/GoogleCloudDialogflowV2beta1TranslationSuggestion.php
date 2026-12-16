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

class GoogleCloudDialogflowV2beta1TranslationSuggestion extends \Google\Model
{
  protected $originalMessageType = GoogleCloudDialogflowV2beta1MessageEntry::class;
  protected $originalMessageDataType = '';
  protected $translatedMessageType = GoogleCloudDialogflowV2beta1MessageEntry::class;
  protected $translatedMessageDataType = '';

  /**
   * @param GoogleCloudDialogflowV2beta1MessageEntry $originalMessage
   */
  public function setOriginalMessage(GoogleCloudDialogflowV2beta1MessageEntry $originalMessage)
  {
    $this->originalMessage = $originalMessage;
  }
  /**
   * @return GoogleCloudDialogflowV2beta1MessageEntry
   */
  public function getOriginalMessage()
  {
    return $this->originalMessage;
  }
  /**
   * @param GoogleCloudDialogflowV2beta1MessageEntry $translatedMessage
   */
  public function setTranslatedMessage(GoogleCloudDialogflowV2beta1MessageEntry $translatedMessage)
  {
    $this->translatedMessage = $translatedMessage;
  }
  /**
   * @return GoogleCloudDialogflowV2beta1MessageEntry
   */
  public function getTranslatedMessage()
  {
    return $this->translatedMessage;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDialogflowV2beta1TranslationSuggestion::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1TranslationSuggestion');
