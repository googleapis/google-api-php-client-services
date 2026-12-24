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

namespace Google\Service\HangoutsChat;

class StreamContentChunk extends \Google\Model
{
  protected $accessoryWidgetType = AccessoryWidget::class;
  protected $accessoryWidgetDataType = '';
  protected $cardType = CardWithId::class;
  protected $cardDataType = '';
  protected $citationType = Citation::class;
  protected $citationDataType = '';
  protected $citedSourceType = CitedSource::class;
  protected $citedSourceDataType = '';
  protected $stepType = Step::class;
  protected $stepDataType = '';
  /**
   * Optional. Text content of the stream message. Concatenated across append
   * requests and replaced when `stream_content_chunks` is included in an update
   * request. Supports Markdown formatting when `markup_syntax` is set to
   * `MARKUP_SYNTAX_MARKDOWN`.
   *
   * @var string
   */
  public $text;

  /**
   * Optional. An interactive widget that appears at the bottom of a message.
   * Only supported when committing a stream message; ignored otherwise. For
   * details, see [Add interactive widgets at the bottom of a
   * message](https://developers.google.com/workspace/chat/create-messages#add-
   * accessory-widgets).
   *
   * @param AccessoryWidget $accessoryWidget
   */
  public function setAccessoryWidget(AccessoryWidget $accessoryWidget)
  {
    $this->accessoryWidget = $accessoryWidget;
  }
  /**
   * @return AccessoryWidget
   */
  public function getAccessoryWidget()
  {
    return $this->accessoryWidget;
  }
  /**
   * Optional. A [card](https://developers.google.com/workspace/chat/api/referen
   * ce/rest/v1/cards). Only supported when committing a stream message; ignored
   * otherwise. To learn how to create a message that contains cards, see [Send
   * a message](https://developers.google.com/workspace/chat/create-messages).
   * [Card builder](https://addons.gsuite.google.com/uikit/builder)
   *
   * @param CardWithId $card
   */
  public function setCard(CardWithId $card)
  {
    $this->card = $card;
  }
  /**
   * @return CardWithId
   */
  public function getCard()
  {
    return $this->card;
  }
  /**
   * Optional. An inline citation referenced within the message text (via ``
   * tags) that renders as an interactive hover card. Only supported when the
   * stream message's `markup_syntax` is set to `MARKUP_SYNTAX_MARKDOWN`. If a
   * citation with a duplicate `id` is provided, it overwrites the existing
   * citation with the same `id`.
   *
   * @param Citation $citation
   */
  public function setCitation(Citation $citation)
  {
    $this->citation = $citation;
  }
  /**
   * @return Citation
   */
  public function getCitation()
  {
    return $this->citation;
  }
  /**
   * Optional. A source to be displayed under the message as a footer link. Only
   * supported when committing a stream message; ignored otherwise.
   *
   * @param CitedSource $citedSource
   */
  public function setCitedSource(CitedSource $citedSource)
  {
    $this->citedSource = $citedSource;
  }
  /**
   * @return CitedSource
   */
  public function getCitedSource()
  {
    return $this->citedSource;
  }
  /**
   * Optional. A step that the Chat app performed while generating the response,
   * such as a reasoning step or tool call.
   *
   * @param Step $step
   */
  public function setStep(Step $step)
  {
    $this->step = $step;
  }
  /**
   * @return Step
   */
  public function getStep()
  {
    return $this->step;
  }
  /**
   * Optional. Text content of the stream message. Concatenated across append
   * requests and replaced when `stream_content_chunks` is included in an update
   * request. Supports Markdown formatting when `markup_syntax` is set to
   * `MARKUP_SYNTAX_MARKDOWN`.
   *
   * @param string $text
   */
  public function setText($text)
  {
    $this->text = $text;
  }
  /**
   * @return string
   */
  public function getText()
  {
    return $this->text;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(StreamContentChunk::class, 'Google_Service_HangoutsChat_StreamContentChunk');
