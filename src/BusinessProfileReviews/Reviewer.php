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

namespace Google\Service\BusinessProfileReviews;

class Reviewer extends \Google\Model
{
  /**
   * Output only. The name of the reviewer.
   *
   * @var string
   */
  public $displayName;
  /**
   * Output only. The profile photo link of the reviewer.
   *
   * @var string
   */
  public $profilePhotoUri;

  /**
   * Output only. The name of the reviewer.
   *
   * @param string $displayName
   */
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  /**
   * @return string
   */
  public function getDisplayName()
  {
    return $this->displayName;
  }
  /**
   * Output only. The profile photo link of the reviewer.
   *
   * @param string $profilePhotoUri
   */
  public function setProfilePhotoUri($profilePhotoUri)
  {
    $this->profilePhotoUri = $profilePhotoUri;
  }
  /**
   * @return string
   */
  public function getProfilePhotoUri()
  {
    return $this->profilePhotoUri;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Reviewer::class, 'Google_Service_BusinessProfileReviews_Reviewer');
