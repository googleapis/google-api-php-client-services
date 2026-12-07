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

class GoogleChatV1Icon extends \Google\Model
{
  /**
   * Optional. The alternative text of this icon that's used for accessibility.
   *
   * @var string
   */
  public $altText;
  protected $materialIconType = GoogleAppsCardV1MaterialIcon::class;
  protected $materialIconDataType = '';

  /**
   * Optional. The alternative text of this icon that's used for accessibility.
   *
   * @param string $altText
   */
  public function setAltText($altText)
  {
    $this->altText = $altText;
  }
  /**
   * @return string
   */
  public function getAltText()
  {
    return $this->altText;
  }
  /**
   * Displays one of the [Google Material
   * Icons](https://fonts.google.com/icons). For example, to display a [checkbox
   * icon](https://fonts.google.com/icons?selected=Material%20Symbols%20Outlined
   * %3Acheck_box%3AFILL%400%3Bwght%40400%3BGRAD%400%3Bopsz%4048), use ```
   * "material_icon": { "name": "check_box" } ```
   *
   * @param GoogleAppsCardV1MaterialIcon $materialIcon
   */
  public function setMaterialIcon(GoogleAppsCardV1MaterialIcon $materialIcon)
  {
    $this->materialIcon = $materialIcon;
  }
  /**
   * @return GoogleAppsCardV1MaterialIcon
   */
  public function getMaterialIcon()
  {
    return $this->materialIcon;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleChatV1Icon::class, 'Google_Service_HangoutsChat_GoogleChatV1Icon');
