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

class LiveChatMessageListResponse extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $activePollItemType = LiveChatMessage::class;
  protected $activePollItemDataType = '';
  /**
   * Output only. Etag of this resource.
   *
   * @var string
   */
  public $etag;
  /**
   * Serialized EventId of the request which produced this response.
   *
   * @deprecated
   * @var string
   */
  public $eventId;
  protected $itemsType = LiveChatMessage::class;
  protected $itemsDataType = 'array';
  /**
   * Output only. Identifies what kind of resource this is. Value: the fixed
   * string `"youtube#liveChatMessageListResponse"`.
   *
   * @var string
   */
  public $kind;
  /**
   * The token to pass as the `pageToken` parameter to retrieve the next page of
   * messages, or to reopen `liveChatMessages.streamList` after the server
   * closes the stream or your client disconnects.
   *
   * @var string
   */
  public $nextPageToken;
  /**
   * The date and time when the underlying stream went offline.
   *
   * @var string
   */
  public $offlineAt;
  protected $pageInfoType = PageInfo::class;
  protected $pageInfoDataType = '';
  /**
   * The amount of time, in milliseconds, that the client should wait before
   * polling again. Returned by `liveChatMessages.list` only; omitted by
   * `liveChatMessages.streamList`.
   *
   * @var string
   */
  public $pollingIntervalMillis;
  protected $tokenPaginationType = TokenPagination::class;
  protected $tokenPaginationDataType = '';
  /**
   * Identifies the visitor.
   *
   * @deprecated
   * @var string
   */
  public $visitorId;

  /**
   * The active poll, returned as a `liveChatMessage` resource whose
   * `snippet.type` is `pollEvent`. Set when there is an active poll; at most
   * one active poll can exist per chat.
   *
   * @param LiveChatMessage $activePollItem
   */
  public function setActivePollItem(LiveChatMessage $activePollItem)
  {
    $this->activePollItem = $activePollItem;
  }
  /**
   * @return LiveChatMessage
   */
  public function getActivePollItem()
  {
    return $this->activePollItem;
  }
  /**
   * Output only. Etag of this resource.
   *
   * @param string $etag
   */
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  /**
   * @return string
   */
  public function getEtag()
  {
    return $this->etag;
  }
  /**
   * Serialized EventId of the request which produced this response.
   *
   * @deprecated
   * @param string $eventId
   */
  public function setEventId($eventId)
  {
    $this->eventId = $eventId;
  }
  /**
   * @deprecated
   * @return string
   */
  public function getEventId()
  {
    return $this->eventId;
  }
  /**
   * A list of messages. Each item is a `liveChatMessage` resource.
   *
   * @param LiveChatMessage[] $items
   */
  public function setItems($items)
  {
    $this->items = $items;
  }
  /**
   * @return LiveChatMessage[]
   */
  public function getItems()
  {
    return $this->items;
  }
  /**
   * Output only. Identifies what kind of resource this is. Value: the fixed
   * string `"youtube#liveChatMessageListResponse"`.
   *
   * @param string $kind
   */
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  /**
   * @return string
   */
  public function getKind()
  {
    return $this->kind;
  }
  /**
   * The token to pass as the `pageToken` parameter to retrieve the next page of
   * messages, or to reopen `liveChatMessages.streamList` after the server
   * closes the stream or your client disconnects.
   *
   * @param string $nextPageToken
   */
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  /**
   * @return string
   */
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  /**
   * The date and time when the underlying stream went offline.
   *
   * @param string $offlineAt
   */
  public function setOfflineAt($offlineAt)
  {
    $this->offlineAt = $offlineAt;
  }
  /**
   * @return string
   */
  public function getOfflineAt()
  {
    return $this->offlineAt;
  }
  /**
   * General pagination information.
   *
   * @param PageInfo $pageInfo
   */
  public function setPageInfo(PageInfo $pageInfo)
  {
    $this->pageInfo = $pageInfo;
  }
  /**
   * @return PageInfo
   */
  public function getPageInfo()
  {
    return $this->pageInfo;
  }
  /**
   * The amount of time, in milliseconds, that the client should wait before
   * polling again. Returned by `liveChatMessages.list` only; omitted by
   * `liveChatMessages.streamList`.
   *
   * @param string $pollingIntervalMillis
   */
  public function setPollingIntervalMillis($pollingIntervalMillis)
  {
    $this->pollingIntervalMillis = $pollingIntervalMillis;
  }
  /**
   * @return string
   */
  public function getPollingIntervalMillis()
  {
    return $this->pollingIntervalMillis;
  }
  /**
   * @deprecated
   * @param TokenPagination $tokenPagination
   */
  public function setTokenPagination(TokenPagination $tokenPagination)
  {
    $this->tokenPagination = $tokenPagination;
  }
  /**
   * @deprecated
   * @return TokenPagination
   */
  public function getTokenPagination()
  {
    return $this->tokenPagination;
  }
  /**
   * Identifies the visitor.
   *
   * @deprecated
   * @param string $visitorId
   */
  public function setVisitorId($visitorId)
  {
    $this->visitorId = $visitorId;
  }
  /**
   * @deprecated
   * @return string
   */
  public function getVisitorId()
  {
    return $this->visitorId;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(LiveChatMessageListResponse::class, 'Google_Service_YouTube_LiveChatMessageListResponse');
