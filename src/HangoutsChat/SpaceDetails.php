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

class SpaceDetails extends \Google\Model
{
  protected $avatarType = Avatar::class;
  protected $avatarDataType = '';
  /**
   * Optional. A description of the space. For example, describe the space's
   * discussion topic, functional purpose, or participants. Supports up to 4,096
   * characters.
   *
   * @var string
   */
  public $description;
  /**
   * Optional. The space's rules, expectations, and etiquette. Supports up to
   * 5,000 characters.
   *
   * @var string
   */
  public $guidelines;

  /**
   * Optional. An avatar that displays next to the space's display name. Only
   * supported for spaces where `spaceType` is `SPACE`. When unset, Google Chat
   * displays a default monogram. Only Unicode emojis are supported; custom
   * emoji avatars aren't supported.
   *
   * @param Avatar $avatar
   */
  public function setAvatar(Avatar $avatar)
  {
    $this->avatar = $avatar;
  }
  /**
   * @return Avatar
   */
  public function getAvatar()
  {
    return $this->avatar;
  }
  /**
   * Optional. A description of the space. For example, describe the space's
   * discussion topic, functional purpose, or participants. Supports up to 4,096
   * characters.
   *
   * @param string $description
   */
  public function setDescription($description)
  {
    $this->description = $description;
  }
  /**
   * @return string
   */
  public function getDescription()
  {
    return $this->description;
  }
  /**
   * Optional. The space's rules, expectations, and etiquette. Supports up to
   * 5,000 characters.
   *
   * @param string $guidelines
   */
  public function setGuidelines($guidelines)
  {
    $this->guidelines = $guidelines;
  }
  /**
   * @return string
   */
  public function getGuidelines()
  {
    return $this->guidelines;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(SpaceDetails::class, 'Google_Service_HangoutsChat_SpaceDetails');
