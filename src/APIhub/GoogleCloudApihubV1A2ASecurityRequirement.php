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

namespace Google\Service\APIhub;

class GoogleCloudApihubV1A2ASecurityRequirement extends \Google\Model
{
  protected $schemesType = GoogleCloudApihubV1StringList::class;
  protected $schemesDataType = 'map';

  /**
   * Optional. Map of security scheme name to the list of required scopes for
   * that scheme.
   *
   * @param GoogleCloudApihubV1StringList[] $schemes
   */
  public function setSchemes($schemes)
  {
    $this->schemes = $schemes;
  }
  /**
   * @return GoogleCloudApihubV1StringList[]
   */
  public function getSchemes()
  {
    return $this->schemes;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudApihubV1A2ASecurityRequirement::class, 'Google_Service_APIhub_GoogleCloudApihubV1A2ASecurityRequirement');
