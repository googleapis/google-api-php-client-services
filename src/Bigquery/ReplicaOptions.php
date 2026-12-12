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

namespace Google\Service\Bigquery;

class ReplicaOptions extends \Google\Model
{
  /**
   * Optional. The default Cloud KMS encryption key resource name for the
   * replica.
   *
   * @var string
   */
  public $defaultKmsKeyName;

  /**
   * Optional. The default Cloud KMS encryption key resource name for the
   * replica.
   *
   * @param string $defaultKmsKeyName
   */
  public function setDefaultKmsKeyName($defaultKmsKeyName)
  {
    $this->defaultKmsKeyName = $defaultKmsKeyName;
  }
  /**
   * @return string
   */
  public function getDefaultKmsKeyName()
  {
    return $this->defaultKmsKeyName;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ReplicaOptions::class, 'Google_Service_Bigquery_ReplicaOptions');
