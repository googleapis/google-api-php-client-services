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

namespace Google\Service\CloudAsset;

class IdentitySelector extends \Google\Model
{
  /**
   * Required. The identity, specified in the form of a principal in an [IAM
   * policy binding](https://cloud.google.com/iam/reference/rest/v1/Binding).
   * Examples of supported forms are: `"user:mike@example.com"`,
   * `"group:admins@example.com"`, `"domain:google.com"`, `"serviceAccount:my-
   * project-id@appspot.gserviceaccount.com"`. Wildcard characters (such as `*`
   * and `?`) aren't supported. You must provide a specific identity.
   *
   * @var string
   */
  public $identity;

  /**
   * Required. The identity, specified in the form of a principal in an [IAM
   * policy binding](https://cloud.google.com/iam/reference/rest/v1/Binding).
   * Examples of supported forms are: `"user:mike@example.com"`,
   * `"group:admins@example.com"`, `"domain:google.com"`, `"serviceAccount:my-
   * project-id@appspot.gserviceaccount.com"`. Wildcard characters (such as `*`
   * and `?`) aren't supported. You must provide a specific identity.
   *
   * @param string $identity
   */
  public function setIdentity($identity)
  {
    $this->identity = $identity;
  }
  /**
   * @return string
   */
  public function getIdentity()
  {
    return $this->identity;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(IdentitySelector::class, 'Google_Service_CloudAsset_IdentitySelector');
