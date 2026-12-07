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

use Google\Service\HangoutsChat\ListThreadsResponse;
use Google\Service\HangoutsChat\Thread;

/**
 * The "threads" collection of methods.
 * Typical usage is:
 *  <code>
 *   $chatService = new Google\Service\HangoutsChat(...);
 *   $threads = $chatService->spaces_threads;
 *  </code>
 */
class SpacesThreads extends \Google\Service\Resource
{
  /**
   * Gets details about a thread in a 1:1 App DM space. Supports the following
   * types of
   * [authentication](https://developers.google.com/workspace/chat/authenticate-
   * authorize): - [App
   * authentication](https://developers.google.com/workspace/chat/authenticate-
   * authorize-chat-app) with the authorization scope: -
   * `https://www.googleapis.com/auth/chat.bot` Only supported in 1:1 App DM
   * spaces. Calls in other space types or using user authentication will return
   * an error. (threads.get)
   *
   * @param string $name Required. Resource name of the thread to retrieve.
   * Format: `spaces/{space}/threads/{thread}`
   * @param array $optParams Optional parameters.
   * @return Thread
   * @throws \Google\Service\Exception
   */
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Thread::class);
  }
  /**
   * Lists threads in a 1:1 App DM space. Supports the following types of
   * [authentication](https://developers.google.com/workspace/chat/authenticate-
   * authorize): - [App
   * authentication](https://developers.google.com/workspace/chat/authenticate-
   * authorize-chat-app) with the authorization scope: -
   * `https://www.googleapis.com/auth/chat.bot` Only supported in 1:1 App DM
   * spaces. Calls in other space types or using user authentication will return
   * an error. (threads.listSpacesThreads)
   *
   * @param string $parent Required. The resource name of the space to list
   * threads from. Format: `spaces/{space}`
   * @param array $optParams Optional parameters.
   *
   * @opt_param int pageSize Optional. The maximum number of threads to return.
   * The service may return fewer than this value. If unspecified, at most 50
   * threads will be returned. The maximum value is 1000; values above 1000 will
   * be coerced to 1000.
   * @opt_param string pageToken Optional. A page token received from a previous
   * `ListThreads` call. Provide this to retrieve the subsequent page.
   * @return ListThreadsResponse
   * @throws \Google\Service\Exception
   */
  public function listSpacesThreads($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListThreadsResponse::class);
  }
  /**
   * Updates a thread in a 1:1 App DM space. Supports the following types of
   * [authentication](https://developers.google.com/workspace/chat/authenticate-
   * authorize): - [App
   * authentication](https://developers.google.com/workspace/chat/authenticate-
   * authorize-chat-app) with the authorization scope: -
   * `https://www.googleapis.com/auth/chat.bot` Only supported in 1:1 App DM
   * spaces. Calls in other space types or using user authentication will return
   * an error. (threads.patch)
   *
   * @param string $name Identifier. Resource name of the thread. Example:
   * `spaces/{space}/threads/{thread}`
   * @param Thread $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string updateMask Required. The list of fields to update.
   * Specifying `*` or `thread_metadata` replaces all `thread_metadata` fields, so
   * the request must include both `title` and `icon`. To update a single field,
   * specify `thread_metadata.title` or `thread_metadata.icon`. Currently
   * supported field paths: - `thread_metadata` - `thread_metadata.title` -
   * `thread_metadata.icon`
   * @return Thread
   * @throws \Google\Service\Exception
   */
  public function patch($name, Thread $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Thread::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(SpacesThreads::class, 'Google_Service_HangoutsChat_Resource_SpacesThreads');
