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

class BrandPartner extends \Google\Model
{
  /**
   * Optional. Input only. Channel handle (must begin with `"@"`). Set either
   * `channelId` or `channelHandle` when linking a brand partner. This field is
   * accepted on write requests only; responses return `channelId`.
   *
   * @var string
   */
  public $channelHandle;
  /**
   * Optional. External channel ID (must begin with `"UC"`). Set either
   * `channelId` or `channelHandle` when linking a brand partner (only
   * `channelId` is returned in responses). Omitting both (or omitting the
   * `brandPartner` object from the request body) when updating the
   * `brandPartner` part removes an existing link.
   *
   * @var string
   */
  public $channelId;

  /**
   * Optional. Input only. Channel handle (must begin with `"@"`). Set either
   * `channelId` or `channelHandle` when linking a brand partner. This field is
   * accepted on write requests only; responses return `channelId`.
   *
   * @param string $channelHandle
   */
  public function setChannelHandle($channelHandle)
  {
    $this->channelHandle = $channelHandle;
  }
  /**
   * @return string
   */
  public function getChannelHandle()
  {
    return $this->channelHandle;
  }
  /**
   * Optional. External channel ID (must begin with `"UC"`). Set either
   * `channelId` or `channelHandle` when linking a brand partner (only
   * `channelId` is returned in responses). Omitting both (or omitting the
   * `brandPartner` object from the request body) when updating the
   * `brandPartner` part removes an existing link.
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
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(BrandPartner::class, 'Google_Service_YouTube_BrandPartner');
