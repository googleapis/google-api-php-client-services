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

namespace Google\Service\SearchConsole;

class ScPlatformProperty extends \Google\Model
{
  /**
   * The platform is unknown.
   */
  public const PLATFORM_PLATFORM_UNSPECIFIED = 'PLATFORM_UNSPECIFIED';
  /**
   * YouTube.
   */
  public const PLATFORM_YOUTUBE = 'YOUTUBE';
  /**
   * Instagram.
   */
  public const PLATFORM_INSTAGRAM = 'INSTAGRAM';
  /**
   * TikTok.
   */
  public const PLATFORM_TIKTOK = 'TIKTOK';
  /**
   * X (formerly Twitter).
   */
  public const PLATFORM_X = 'X';
  /**
   * The profile handle. May be unset.
   *
   * @var string
   */
  public $handle;
  /**
   * The content platform.
   *
   * @var string
   */
  public $platform;

  /**
   * The profile handle. May be unset.
   *
   * @param string $handle
   */
  public function setHandle($handle)
  {
    $this->handle = $handle;
  }
  /**
   * @return string
   */
  public function getHandle()
  {
    return $this->handle;
  }
  /**
   * The content platform.
   *
   * Accepted values: PLATFORM_UNSPECIFIED, YOUTUBE, INSTAGRAM, TIKTOK, X
   *
   * @param self::PLATFORM_* $platform
   */
  public function setPlatform($platform)
  {
    $this->platform = $platform;
  }
  /**
   * @return self::PLATFORM_*
   */
  public function getPlatform()
  {
    return $this->platform;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ScPlatformProperty::class, 'Google_Service_SearchConsole_ScPlatformProperty');
