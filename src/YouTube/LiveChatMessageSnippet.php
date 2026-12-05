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

class LiveChatMessageSnippet extends \Google\Model
{
  public const TYPE_invalidType = 'invalidType';
  /**
   * A user sent a text message.
   */
  public const TYPE_textMessageEvent = 'textMessageEvent';
  /**
   * Signifies that a message was deleted after creation.
   */
  public const TYPE_tombstone = 'tombstone';
  /**
   * Deprecated: Fan Funding events are no longer returned.
   *
   * @deprecated
   */
  public const TYPE_fanFundingEvent = 'fanFundingEvent';
  /**
   * Legacy event type no longer emitted by the API.
   */
  public const TYPE_chatEndedEvent = 'chatEndedEvent';
  /**
   * The chat entered members-only mode.
   */
  public const TYPE_sponsorOnlyModeStartedEvent = 'sponsorOnlyModeStartedEvent';
  /**
   * The chat exited members-only mode.
   */
  public const TYPE_sponsorOnlyModeEndedEvent = 'sponsorOnlyModeEndedEvent';
  /**
   * A viewer joined or upgraded a channel membership.
   */
  public const TYPE_newSponsorEvent = 'newSponsorEvent';
  /**
   * A channel member sent a Member Milestone Chat.
   */
  public const TYPE_memberMilestoneChatEvent = 'memberMilestoneChatEvent';
  /**
   * A user purchased gift memberships for other viewers.
   */
  public const TYPE_membershipGiftingEvent = 'membershipGiftingEvent';
  /**
   * A viewer received a gift membership.
   */
  public const TYPE_giftMembershipReceivedEvent = 'giftMembershipReceivedEvent';
  /**
   * @deprecated
   */
  public const TYPE_messageDeletedEvent = 'messageDeletedEvent';
  /**
   * @deprecated
   */
  public const TYPE_messageRetractedEvent = 'messageRetractedEvent';
  /**
   * A moderator banned or timed out a user.
   */
  public const TYPE_userBannedEvent = 'userBannedEvent';
  /**
   * A user purchased a Super Chat.
   */
  public const TYPE_superChatEvent = 'superChatEvent';
  /**
   * A user purchased a Super Sticker.
   */
  public const TYPE_superStickerEvent = 'superStickerEvent';
  /**
   * A live poll was created or closed.
   */
  public const TYPE_pollEvent = 'pollEvent';
  /**
   * A virtual gift sent by a viewer to support a creator.
   */
  public const TYPE_giftEvent = 'giftEvent';
  /**
   * Output only. The ID of the user associated with authoring this message.
   * This field is populated based on `snippet.type`: * `textMessageEvent`: The
   * user who wrote the message. * `tombstone`: The original author of the
   * deleted message. * `sponsorOnlyModeStartedEvent` and
   * `sponsorOnlyModeEndedEvent`: The channel owner. * `superChatEvent`: The
   * user who purchased the Super Chat. * `superStickerEvent`: The user who
   * purchased the Super Sticker. * `newSponsorEvent`: The user who joined or
   * upgraded a membership. * `memberMilestoneChatEvent`: The member who sent
   * the milestone message. * `membershipGiftingEvent`: The user who purchased
   * the gift memberships. * `giftMembershipReceivedEvent`: The user who
   * received the gift membership. * `userBannedEvent`: The moderator who took
   * the ban or timeout action. * `pollEvent`: The user who created the poll. *
   * `giftEvent`: The user who sent the gift. * `fanFundingEvent` (deprecated):
   * The user who funded the broadcast.
   *
   * @var string
   */
  public $authorChannelId;
  /**
   * Output only. Contains a string that can be displayed to users. Omitted for
   * silent events that have no display message, such as `tombstone`,
   * `userBannedEvent`, and `pollEvent`.
   *
   * @var string
   */
  public $displayMessage;
  protected $fanFundingEventDetailsType = LiveChatFanFundingEventDetails::class;
  protected $fanFundingEventDetailsDataType = '';
  protected $giftDetailsType = LiveChatGiftDetails::class;
  protected $giftDetailsDataType = '';
  protected $giftMembershipReceivedDetailsType = LiveChatGiftMembershipReceivedDetails::class;
  protected $giftMembershipReceivedDetailsDataType = '';
  /**
   * Output only. Whether the message has display content that should be
   * displayed to users.
   *
   * @var bool
   */
  public $hasDisplayContent;
  /**
   * The ID that uniquely identifies the live chat associated with this message.
   * The live chat ID for a broadcast appears in the [liveBroadcast](https://dev
   * elopers.google.com/youtube/data/reference/rest/v3/liveBroadcasts#LiveBroadc
   * ast) resource's `snippet.liveChatId` property or the [video](https://develo
   * pers.google.com/youtube/data/reference/rest/v3/videos#Video.FIELDS.live_str
   * eaming_details) resource's `liveStreamingDetails.activeLiveChatId`
   * property.
   *
   * @var string
   */
  public $liveChatId;
  protected $memberMilestoneChatDetailsType = LiveChatMemberMilestoneChatDetails::class;
  protected $memberMilestoneChatDetailsDataType = '';
  protected $membershipGiftingDetailsType = LiveChatMembershipGiftingDetails::class;
  protected $membershipGiftingDetailsDataType = '';
  protected $messageDeletedDetailsType = LiveChatMessageDeletedDetails::class;
  protected $messageDeletedDetailsDataType = '';
  protected $messageRetractedDetailsType = LiveChatMessageRetractedDetails::class;
  protected $messageRetractedDetailsDataType = '';
  protected $newSponsorDetailsType = LiveChatNewSponsorDetails::class;
  protected $newSponsorDetailsDataType = '';
  protected $pollDetailsType = LiveChatPollDetails::class;
  protected $pollDetailsDataType = '';
  /**
   * The date and time when the message was orignally published.
   *
   * @var string
   */
  public $publishedAt;
  protected $superChatDetailsType = LiveChatSuperChatDetails::class;
  protected $superChatDetailsDataType = '';
  protected $superStickerDetailsType = LiveChatSuperStickerDetails::class;
  protected $superStickerDetailsDataType = '';
  protected $textMessageDetailsType = LiveChatTextMessageDetails::class;
  protected $textMessageDetailsDataType = '';
  /**
   * The type of message. This property is always present and determines the
   * contents of the message and which fields appear in the resource. *
   * `textMessageEvent`: A user sent a text message. * `tombstone`: Signifies
   * that a message used to exist with this ID and publish time, but has since
   * been deleted. Only `snippet.liveChatId`, `snippet.type`,
   * `snippet.authorChannelId`, and `snippet.publishedAt` are populated. Removed
   * `superChatEvent`, `superStickerEvent`, `newSponsorEvent`,
   * `membershipGiftingEvent`, `giftMembershipReceivedEvent`, and `giftEvent`
   * messages are omitted instead of returning tombstones; removed
   * `memberMilestoneChatEvent` messages return tombstones. * `fanFundingEvent`:
   * Deprecated. As of February 28, 2017, `liveChatMessage` resources no longer
   * return Fan Funding events. * `chatEndedEvent`: Legacy event type no longer
   * emitted by the API. Once a live chat ends, requests return HTTP 403
   * `liveChatEnded`. * `sponsorOnlyModeStartedEvent`: The chat entered members-
   * only mode, restricting new messages to channel members. Includes localized
   * text in `snippet.displayMessage`. * `sponsorOnlyModeEndedEvent`: The chat
   * exited members-only mode, allowing non-members to send messages. Includes
   * localized text in `snippet.displayMessage`. * `newSponsorEvent`: A viewer
   * joined or upgraded a channel membership. `snippet.authorChannelId` and
   * `authorDetails` identify the member. * `memberMilestoneChatEvent`: A
   * channel member sent a [Member Milestone
   * Chat](https://support.google.com/youtube/answer/9072033#zippy=%2Cother-
   * updates%2Cmonetization). * `membershipGiftingEvent`: A user purchased gift
   * memberships for other viewers. * `giftMembershipReceivedEvent`: A viewer
   * received a gift membership. * `userBannedEvent`: A moderator banned or
   * timed out a user. `snippet.authorChannelId` and `authorDetails` identify
   * the moderator. * `superChatEvent`: A user purchased a Super Chat. *
   * `superStickerEvent`: A user purchased a Super Sticker. * `pollEvent`: A
   * live poll was created or closed. * `giftEvent`: A user redeemed Jewels for
   * a virtual gift.
   *
   * @var string
   */
  public $type;
  protected $userBannedDetailsType = LiveChatUserBannedMessageDetails::class;
  protected $userBannedDetailsDataType = '';

  /**
   * Output only. The ID of the user associated with authoring this message.
   * This field is populated based on `snippet.type`: * `textMessageEvent`: The
   * user who wrote the message. * `tombstone`: The original author of the
   * deleted message. * `sponsorOnlyModeStartedEvent` and
   * `sponsorOnlyModeEndedEvent`: The channel owner. * `superChatEvent`: The
   * user who purchased the Super Chat. * `superStickerEvent`: The user who
   * purchased the Super Sticker. * `newSponsorEvent`: The user who joined or
   * upgraded a membership. * `memberMilestoneChatEvent`: The member who sent
   * the milestone message. * `membershipGiftingEvent`: The user who purchased
   * the gift memberships. * `giftMembershipReceivedEvent`: The user who
   * received the gift membership. * `userBannedEvent`: The moderator who took
   * the ban or timeout action. * `pollEvent`: The user who created the poll. *
   * `giftEvent`: The user who sent the gift. * `fanFundingEvent` (deprecated):
   * The user who funded the broadcast.
   *
   * @param string $authorChannelId
   */
  public function setAuthorChannelId($authorChannelId)
  {
    $this->authorChannelId = $authorChannelId;
  }
  /**
   * @return string
   */
  public function getAuthorChannelId()
  {
    return $this->authorChannelId;
  }
  /**
   * Output only. Contains a string that can be displayed to users. Omitted for
   * silent events that have no display message, such as `tombstone`,
   * `userBannedEvent`, and `pollEvent`.
   *
   * @param string $displayMessage
   */
  public function setDisplayMessage($displayMessage)
  {
    $this->displayMessage = $displayMessage;
  }
  /**
   * @return string
   */
  public function getDisplayMessage()
  {
    return $this->displayMessage;
  }
  /**
   * Output only. Deprecated: As of February 28, 2017, `liveChatMessage`
   * resources no longer return details for Fan Funding events. Only set if
   * `snippet.type` is `fanFundingEvent`.
   *
   * @deprecated
   * @param LiveChatFanFundingEventDetails $fanFundingEventDetails
   */
  public function setFanFundingEventDetails(LiveChatFanFundingEventDetails $fanFundingEventDetails)
  {
    $this->fanFundingEventDetails = $fanFundingEventDetails;
  }
  /**
   * @deprecated
   * @return LiveChatFanFundingEventDetails
   */
  public function getFanFundingEventDetails()
  {
    return $this->fanFundingEventDetails;
  }
  /**
   * Output only. Details about the gift event. Only set if `snippet.type` is
   * `giftEvent`.
   *
   * @param LiveChatGiftDetails $giftDetails
   */
  public function setGiftDetails(LiveChatGiftDetails $giftDetails)
  {
    $this->giftDetails = $giftDetails;
  }
  /**
   * @return LiveChatGiftDetails
   */
  public function getGiftDetails()
  {
    return $this->giftDetails;
  }
  /**
   * Output only. Details about the Gift Membership Received event. Only set if
   * `snippet.type` is `giftMembershipReceivedEvent`.
   *
   * @param LiveChatGiftMembershipReceivedDetails $giftMembershipReceivedDetails
   */
  public function setGiftMembershipReceivedDetails(LiveChatGiftMembershipReceivedDetails $giftMembershipReceivedDetails)
  {
    $this->giftMembershipReceivedDetails = $giftMembershipReceivedDetails;
  }
  /**
   * @return LiveChatGiftMembershipReceivedDetails
   */
  public function getGiftMembershipReceivedDetails()
  {
    return $this->giftMembershipReceivedDetails;
  }
  /**
   * Output only. Whether the message has display content that should be
   * displayed to users.
   *
   * @param bool $hasDisplayContent
   */
  public function setHasDisplayContent($hasDisplayContent)
  {
    $this->hasDisplayContent = $hasDisplayContent;
  }
  /**
   * @return bool
   */
  public function getHasDisplayContent()
  {
    return $this->hasDisplayContent;
  }
  /**
   * The ID that uniquely identifies the live chat associated with this message.
   * The live chat ID for a broadcast appears in the [liveBroadcast](https://dev
   * elopers.google.com/youtube/data/reference/rest/v3/liveBroadcasts#LiveBroadc
   * ast) resource's `snippet.liveChatId` property or the [video](https://develo
   * pers.google.com/youtube/data/reference/rest/v3/videos#Video.FIELDS.live_str
   * eaming_details) resource's `liveStreamingDetails.activeLiveChatId`
   * property.
   *
   * @param string $liveChatId
   */
  public function setLiveChatId($liveChatId)
  {
    $this->liveChatId = $liveChatId;
  }
  /**
   * @return string
   */
  public function getLiveChatId()
  {
    return $this->liveChatId;
  }
  /**
   * Output only. Details about the [Member Milestone
   * Chat](https://support.google.com/youtube/answer/9072033#zippy=%2Cother-
   * updates%2Cmonetization) event. Only set if `snippet.type` is
   * `memberMilestoneChatEvent`.
   *
   * @param LiveChatMemberMilestoneChatDetails $memberMilestoneChatDetails
   */
  public function setMemberMilestoneChatDetails(LiveChatMemberMilestoneChatDetails $memberMilestoneChatDetails)
  {
    $this->memberMilestoneChatDetails = $memberMilestoneChatDetails;
  }
  /**
   * @return LiveChatMemberMilestoneChatDetails
   */
  public function getMemberMilestoneChatDetails()
  {
    return $this->memberMilestoneChatDetails;
  }
  /**
   * Output only. Details about the Membership Gifting event. Only set if
   * `snippet.type` is `membershipGiftingEvent`.
   *
   * @param LiveChatMembershipGiftingDetails $membershipGiftingDetails
   */
  public function setMembershipGiftingDetails(LiveChatMembershipGiftingDetails $membershipGiftingDetails)
  {
    $this->membershipGiftingDetails = $membershipGiftingDetails;
  }
  /**
   * @return LiveChatMembershipGiftingDetails
   */
  public function getMembershipGiftingDetails()
  {
    return $this->membershipGiftingDetails;
  }
  /**
   * @deprecated
   * @param LiveChatMessageDeletedDetails $messageDeletedDetails
   */
  public function setMessageDeletedDetails(LiveChatMessageDeletedDetails $messageDeletedDetails)
  {
    $this->messageDeletedDetails = $messageDeletedDetails;
  }
  /**
   * @deprecated
   * @return LiveChatMessageDeletedDetails
   */
  public function getMessageDeletedDetails()
  {
    return $this->messageDeletedDetails;
  }
  /**
   * @deprecated
   * @param LiveChatMessageRetractedDetails $messageRetractedDetails
   */
  public function setMessageRetractedDetails(LiveChatMessageRetractedDetails $messageRetractedDetails)
  {
    $this->messageRetractedDetails = $messageRetractedDetails;
  }
  /**
   * @deprecated
   * @return LiveChatMessageRetractedDetails
   */
  public function getMessageRetractedDetails()
  {
    return $this->messageRetractedDetails;
  }
  /**
   * Output only. Details about the New Member Announcement event. Only set if
   * `snippet.type` is `newSponsorEvent`. The term "member" replaces "sponsor".
   *
   * @param LiveChatNewSponsorDetails $newSponsorDetails
   */
  public function setNewSponsorDetails(LiveChatNewSponsorDetails $newSponsorDetails)
  {
    $this->newSponsorDetails = $newSponsorDetails;
  }
  /**
   * @return LiveChatNewSponsorDetails
   */
  public function getNewSponsorDetails()
  {
    return $this->newSponsorDetails;
  }
  /**
   * Details about the poll event. Only set if `snippet.type` is `pollEvent`.
   *
   * @param LiveChatPollDetails $pollDetails
   */
  public function setPollDetails(LiveChatPollDetails $pollDetails)
  {
    $this->pollDetails = $pollDetails;
  }
  /**
   * @return LiveChatPollDetails
   */
  public function getPollDetails()
  {
    return $this->pollDetails;
  }
  /**
   * The date and time when the message was orignally published.
   *
   * @param string $publishedAt
   */
  public function setPublishedAt($publishedAt)
  {
    $this->publishedAt = $publishedAt;
  }
  /**
   * @return string
   */
  public function getPublishedAt()
  {
    return $this->publishedAt;
  }
  /**
   * Output only. Details about the Super Chat event. Only set if `snippet.type`
   * is `superChatEvent`.
   *
   * @param LiveChatSuperChatDetails $superChatDetails
   */
  public function setSuperChatDetails(LiveChatSuperChatDetails $superChatDetails)
  {
    $this->superChatDetails = $superChatDetails;
  }
  /**
   * @return LiveChatSuperChatDetails
   */
  public function getSuperChatDetails()
  {
    return $this->superChatDetails;
  }
  /**
   * Output only. Details about the Super Sticker event. Only set if
   * `snippet.type` is `superStickerEvent`.
   *
   * @param LiveChatSuperStickerDetails $superStickerDetails
   */
  public function setSuperStickerDetails(LiveChatSuperStickerDetails $superStickerDetails)
  {
    $this->superStickerDetails = $superStickerDetails;
  }
  /**
   * @return LiveChatSuperStickerDetails
   */
  public function getSuperStickerDetails()
  {
    return $this->superStickerDetails;
  }
  /**
   * Details about the text message. Only set if `snippet.type` is
   * `textMessageEvent`.
   *
   * @param LiveChatTextMessageDetails $textMessageDetails
   */
  public function setTextMessageDetails(LiveChatTextMessageDetails $textMessageDetails)
  {
    $this->textMessageDetails = $textMessageDetails;
  }
  /**
   * @return LiveChatTextMessageDetails
   */
  public function getTextMessageDetails()
  {
    return $this->textMessageDetails;
  }
  /**
   * The type of message. This property is always present and determines the
   * contents of the message and which fields appear in the resource. *
   * `textMessageEvent`: A user sent a text message. * `tombstone`: Signifies
   * that a message used to exist with this ID and publish time, but has since
   * been deleted. Only `snippet.liveChatId`, `snippet.type`,
   * `snippet.authorChannelId`, and `snippet.publishedAt` are populated. Removed
   * `superChatEvent`, `superStickerEvent`, `newSponsorEvent`,
   * `membershipGiftingEvent`, `giftMembershipReceivedEvent`, and `giftEvent`
   * messages are omitted instead of returning tombstones; removed
   * `memberMilestoneChatEvent` messages return tombstones. * `fanFundingEvent`:
   * Deprecated. As of February 28, 2017, `liveChatMessage` resources no longer
   * return Fan Funding events. * `chatEndedEvent`: Legacy event type no longer
   * emitted by the API. Once a live chat ends, requests return HTTP 403
   * `liveChatEnded`. * `sponsorOnlyModeStartedEvent`: The chat entered members-
   * only mode, restricting new messages to channel members. Includes localized
   * text in `snippet.displayMessage`. * `sponsorOnlyModeEndedEvent`: The chat
   * exited members-only mode, allowing non-members to send messages. Includes
   * localized text in `snippet.displayMessage`. * `newSponsorEvent`: A viewer
   * joined or upgraded a channel membership. `snippet.authorChannelId` and
   * `authorDetails` identify the member. * `memberMilestoneChatEvent`: A
   * channel member sent a [Member Milestone
   * Chat](https://support.google.com/youtube/answer/9072033#zippy=%2Cother-
   * updates%2Cmonetization). * `membershipGiftingEvent`: A user purchased gift
   * memberships for other viewers. * `giftMembershipReceivedEvent`: A viewer
   * received a gift membership. * `userBannedEvent`: A moderator banned or
   * timed out a user. `snippet.authorChannelId` and `authorDetails` identify
   * the moderator. * `superChatEvent`: A user purchased a Super Chat. *
   * `superStickerEvent`: A user purchased a Super Sticker. * `pollEvent`: A
   * live poll was created or closed. * `giftEvent`: A user redeemed Jewels for
   * a virtual gift.
   *
   * Accepted values: invalidType, textMessageEvent, tombstone, fanFundingEvent,
   * chatEndedEvent, sponsorOnlyModeStartedEvent, sponsorOnlyModeEndedEvent,
   * newSponsorEvent, memberMilestoneChatEvent, membershipGiftingEvent,
   * giftMembershipReceivedEvent, messageDeletedEvent, messageRetractedEvent,
   * userBannedEvent, superChatEvent, superStickerEvent, pollEvent, giftEvent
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
   * Output only. Details about a user banned or timed out from the live chat
   * and details about the ban. Only set if `snippet.type` is `userBannedEvent`.
   *
   * @param LiveChatUserBannedMessageDetails $userBannedDetails
   */
  public function setUserBannedDetails(LiveChatUserBannedMessageDetails $userBannedDetails)
  {
    $this->userBannedDetails = $userBannedDetails;
  }
  /**
   * @return LiveChatUserBannedMessageDetails
   */
  public function getUserBannedDetails()
  {
    return $this->userBannedDetails;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(LiveChatMessageSnippet::class, 'Google_Service_YouTube_LiveChatMessageSnippet');
