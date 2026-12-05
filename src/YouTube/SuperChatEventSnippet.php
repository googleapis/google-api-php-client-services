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

namespace Google\Service\YouTube;

class SuperChatEventSnippet extends \Google\Model
{
  /**
   * The purchase amount, in micros of the purchase currency. For example, if
   * the purchase amount is one dollar, the `snippet.amountMicros` property
   * value is `1000000`.
   *
   * @var string
   */
  public $amountMicros;
  /**
   * The YouTube channel ID that identifies the channel that broadcast the live
   * stream associated with the Super Chat event.
   *
   * @var string
   */
  public $channelId;
  /**
   * The text content of the supporter's comment. This property is omitted for
   * Super Sticker events.
   *
   * @var string
   */
  public $commentText;
  /**
   * The date and time when the event occurred.
   *
   * @var string
   */
  public $createdAt;
  /**
   * The currency in which the purchase was made. The value is an [ISO
   * 4217](https://en.wikipedia.org/wiki/ISO_4217) currency code.
   *
   * @var string
   */
  public $currency;
  /**
   * A string, such as `$1.00`, that displays the purchase amount and currency.
   * The string is rendered using the conventions for the language specified by
   * the [`hl`](https://developers.google.com/youtube/data/reference/rest/v3/sup
   * erChatEvents/list#body.QUERY_PARAMETERS.hl) request parameter. By default,
   * display strings use English (`en-US`) formatting (for example, `$1.00`
   * rather than `1,00 $`).
   *
   * @var string
   */
  public $displayString;
  /**
   * Indicates whether the resource represents a Super Sticker, which is a Super
   * Chat purchase with an associated sticker image. This property is set to
   * `true` for Super Sticker events and omitted for Super Chat events; treat a
   * missing value as `false`. When `true`, `snippet.superStickerMetadata`
   * contains metadata describing the Super Sticker.
   *
   * @var bool
   */
  public $isSuperStickerEvent;
  /**
   * The tier for the paid message, based on the purchase amount. In a [`liveCha
   * tMessage`](https://developers.google.com/youtube/data/reference/rest/v3/liv
   * eChatMessages) resource, this value appears in
   * `snippet.superChatDetails.tier` (for Super Chats) or
   * `snippet.superStickerDetails.tier` (for Super Stickers). The tier
   * determines the highlight color in live chat, the maximum message length,
   * and how long the message stays pinned in the ticker. For tier details, see
   * the [YouTube Help
   * Center](https://support.google.com/youtube/answer/9178268).
   *
   * @var string
   */
  public $messageType;
  protected $superStickerMetadataType = SuperStickerMetadata::class;
  protected $superStickerMetadataDataType = '';
  protected $supporterDetailsType = ChannelProfileDetails::class;
  protected $supporterDetailsDataType = '';

  /**
   * The purchase amount, in micros of the purchase currency. For example, if
   * the purchase amount is one dollar, the `snippet.amountMicros` property
   * value is `1000000`.
   *
   * @param string $amountMicros
   */
  public function setAmountMicros($amountMicros)
  {
    $this->amountMicros = $amountMicros;
  }
  /**
   * @return string
   */
  public function getAmountMicros()
  {
    return $this->amountMicros;
  }
  /**
   * The YouTube channel ID that identifies the channel that broadcast the live
   * stream associated with the Super Chat event.
   *
   * @param string $channelId
   */
  public function setChannelId($channelId)
  {
    $this->channelId = $channelId;
  }
  /**
   * @return string
   */
  public function getChannelId()
  {
    return $this->channelId;
  }
  /**
   * The text content of the supporter's comment. This property is omitted for
   * Super Sticker events.
   *
   * @param string $commentText
   */
  public function setCommentText($commentText)
  {
    $this->commentText = $commentText;
  }
  /**
   * @return string
   */
  public function getCommentText()
  {
    return $this->commentText;
  }
  /**
   * The date and time when the event occurred.
   *
   * @param string $createdAt
   */
  public function setCreatedAt($createdAt)
  {
    $this->createdAt = $createdAt;
  }
  /**
   * @return string
   */
  public function getCreatedAt()
  {
    return $this->createdAt;
  }
  /**
   * The currency in which the purchase was made. The value is an [ISO
   * 4217](https://en.wikipedia.org/wiki/ISO_4217) currency code.
   *
   * @param string $currency
   */
  public function setCurrency($currency)
  {
    $this->currency = $currency;
  }
  /**
   * @return string
   */
  public function getCurrency()
  {
    return $this->currency;
  }
  /**
   * A string, such as `$1.00`, that displays the purchase amount and currency.
   * The string is rendered using the conventions for the language specified by
   * the [`hl`](https://developers.google.com/youtube/data/reference/rest/v3/sup
   * erChatEvents/list#body.QUERY_PARAMETERS.hl) request parameter. By default,
   * display strings use English (`en-US`) formatting (for example, `$1.00`
   * rather than `1,00 $`).
   *
   * @param string $displayString
   */
  public function setDisplayString($displayString)
  {
    $this->displayString = $displayString;
  }
  /**
   * @return string
   */
  public function getDisplayString()
  {
    return $this->displayString;
  }
  /**
   * Indicates whether the resource represents a Super Sticker, which is a Super
   * Chat purchase with an associated sticker image. This property is set to
   * `true` for Super Sticker events and omitted for Super Chat events; treat a
   * missing value as `false`. When `true`, `snippet.superStickerMetadata`
   * contains metadata describing the Super Sticker.
   *
   * @param bool $isSuperStickerEvent
   */
  public function setIsSuperStickerEvent($isSuperStickerEvent)
  {
    $this->isSuperStickerEvent = $isSuperStickerEvent;
  }
  /**
   * @return bool
   */
  public function getIsSuperStickerEvent()
  {
    return $this->isSuperStickerEvent;
  }
  /**
   * The tier for the paid message, based on the purchase amount. In a [`liveCha
   * tMessage`](https://developers.google.com/youtube/data/reference/rest/v3/liv
   * eChatMessages) resource, this value appears in
   * `snippet.superChatDetails.tier` (for Super Chats) or
   * `snippet.superStickerDetails.tier` (for Super Stickers). The tier
   * determines the highlight color in live chat, the maximum message length,
   * and how long the message stays pinned in the ticker. For tier details, see
   * the [YouTube Help
   * Center](https://support.google.com/youtube/answer/9178268).
   *
   * @param string $messageType
   */
  public function setMessageType($messageType)
  {
    $this->messageType = $messageType;
  }
  /**
   * @return string
   */
  public function getMessageType()
  {
    return $this->messageType;
  }
  /**
   * Metadata about the Super Sticker. This object is only returned when
   * `snippet.isSuperStickerEvent` is `true`.
   *
   * @param SuperStickerMetadata $superStickerMetadata
   */
  public function setSuperStickerMetadata(SuperStickerMetadata $superStickerMetadata)
  {
    $this->superStickerMetadata = $superStickerMetadata;
  }
  /**
   * @return SuperStickerMetadata
   */
  public function getSuperStickerMetadata()
  {
    return $this->superStickerMetadata;
  }
  /**
   * Details about the supporter's channel. In `superChatEvent` resources,
   * `channelUrl` is returned as a relative path (for example, `/channel/`).
   *
   * @param ChannelProfileDetails $supporterDetails
   */
  public function setSupporterDetails(ChannelProfileDetails $supporterDetails)
  {
    $this->supporterDetails = $supporterDetails;
  }
  /**
   * @return ChannelProfileDetails
   */
  public function getSupporterDetails()
  {
    return $this->supporterDetails;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(SuperChatEventSnippet::class, 'Google_Service_YouTube_SuperChatEventSnippet');
