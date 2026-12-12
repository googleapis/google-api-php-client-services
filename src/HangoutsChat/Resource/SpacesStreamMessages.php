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

namespace Google\Service\HangoutsChat\Resource;

use Google\Service\HangoutsChat\AppendStreamMessageContentRequest;
use Google\Service\HangoutsChat\ChatEmpty;
use Google\Service\HangoutsChat\CommitStreamMessageRequest;
use Google\Service\HangoutsChat\CommitStreamMessageResponse;
use Google\Service\HangoutsChat\StreamMessage;

/**
 * The "streamMessages" collection of methods.
 * Typical usage is:
 *  <code>
 *   $chatService = new Google\Service\HangoutsChat(...);
 *   $streamMessages = $chatService->spaces_streamMessages;
 *  </code>
 */
class SpacesStreamMessages extends \Google\Service\Resource
{
  /**
   * Appends content chunks to an existing stream message in a Google Chat space.
   * Requires [app
   * authentication](https://developers.google.com/workspace/chat/authenticate-
   * authorize-chat-app) with the authorization scope: -
   * `https://www.googleapis.com/auth/chat.bot`
   * (streamMessages.appendStreamMessageContent)
   *
   * @param string $name Required. The resource name of the stream message to
   * append content to. Format: `spaces/{space}/streamMessages/{stream_message}`
   * @param AppendStreamMessageContentRequest $postBody
   * @param array $optParams Optional parameters.
   * @return StreamMessage
   * @throws \Google\Service\Exception
   */
  public function appendStreamMessageContent($name, AppendStreamMessageContentRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('appendStreamMessageContent', [$params], StreamMessage::class);
  }
  /**
   * Commits an active stream message into a finalized message in a Google Chat
   * space. Requires [app
   * authentication](https://developers.google.com/workspace/chat/authenticate-
   * authorize-chat-app) with the authorization scope: -
   * `https://www.googleapis.com/auth/chat.bot` (streamMessages.commit)
   *
   * @param string $name Required. The resource name of the stream message to
   * commit. Format: `spaces/{space}/streamMessages/{stream_message}`
   * @param CommitStreamMessageRequest $postBody
   * @param array $optParams Optional parameters.
   * @return CommitStreamMessageResponse
   * @throws \Google\Service\Exception
   */
  public function commit($name, CommitStreamMessageRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('commit', [$params], CommitStreamMessageResponse::class);
  }
  /**
   * Initiates a new stream message in a Google Chat space. Requires [app
   * authentication](https://developers.google.com/workspace/chat/authenticate-
   * authorize-chat-app) with the authorization scope: -
   * `https://www.googleapis.com/auth/chat.bot` (streamMessages.create)
   *
   * @param string $parent Required. The resource name of the space where the
   * stream message will be created. Format: `spaces/{space}`
   * @param StreamMessage $postBody
   * @param array $optParams Optional parameters.
   * @return StreamMessage
   * @throws \Google\Service\Exception
   */
  public function create($parent, StreamMessage $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], StreamMessage::class);
  }
  /**
   * Deletes an active stream message in a Google Chat space. Requires [app
   * authentication](https://developers.google.com/workspace/chat/authenticate-
   * authorize-chat-app) with the authorization scope: -
   * `https://www.googleapis.com/auth/chat.bot` (streamMessages.delete)
   *
   * @param string $name Required. The resource name of the stream message to
   * delete. Format: `spaces/{space}/streamMessages/{stream_message}`
   * @param array $optParams Optional parameters.
   * @return ChatEmpty
   * @throws \Google\Service\Exception
   */
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ChatEmpty::class);
  }
  /**
   * Updates fields in an active stream message in a Google Chat space. Requires
   * [app
   * authentication](https://developers.google.com/workspace/chat/authenticate-
   * authorize-chat-app) with the authorization scope: -
   * `https://www.googleapis.com/auth/chat.bot` (streamMessages.patch)
   *
   * @param string $name Identifier. Resource name of the stream message. Format:
   * `spaces/{space}/streamMessages/{stream_message}`
   * @param StreamMessage $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string updateMask Required. The field paths to update. Separate
   * multiple values with commas. Currently supported field paths: -
   * `progress_text` - `stream_content_chunks`
   * @return StreamMessage
   * @throws \Google\Service\Exception
   */
  public function patch($name, StreamMessage $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], StreamMessage::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(SpacesStreamMessages::class, 'Google_Service_HangoutsChat_Resource_SpacesStreamMessages');
