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

class ThreadMetadata extends \Google\Model
{
  protected $iconType = GoogleChatV1Icon::class;
  protected $iconDataType = '';
  /**
   * Optional. Title of the thread. A title describing the session's topic. The
   * maximum length is 1024 characters. If not specified, it defaults to the
   * first message in the session.
   *
   * @var string
   */
  public $title;

  /**
   * Optional. Icon of the thread. An icon displayed next to the session title.
   * Only material icons are supported. If not specified, it defaults to the [No
   * tes](https://fonts.google.com/icons?selected=Material+Symbols+Outlined:note
   * s) Material Icon.
   *
   * @param GoogleChatV1Icon $icon
   */
  public function setIcon(GoogleChatV1Icon $icon)
  {
    $this->icon = $icon;
  }
  /**
   * @return GoogleChatV1Icon
   */
  public function getIcon()
  {
    return $this->icon;
  }
  /**
   * Optional. Title of the thread. A title describing the session's topic. The
   * maximum length is 1024 characters. If not specified, it defaults to the
   * first message in the session.
   *
   * @param string $title
   */
  public function setTitle($title)
  {
    $this->title = $title;
  }
  /**
   * @return string
   */
  public function getTitle()
  {
    return $this->title;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ThreadMetadata::class, 'Google_Service_HangoutsChat_ThreadMetadata');
