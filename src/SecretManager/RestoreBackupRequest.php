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

namespace Google\Service\SecretManager;

class RestoreBackupRequest extends \Google\Model
{
  /**
   * Required. ID of the new Secret to be created from this backup. This must be
   * unique within the project. A secret ID is a string with a maximum length of
   * 255 characters and can contain uppercase and lowercase letters, numerals,
   * and the hyphen (`-`) and underscore (`_`) characters.
   *
   * @var string
   */
  public $destinationSecretId;
  /**
   * Required. Parent of the new Secret to be created from this backup. Formats:
   * - `projects/{project}/locations/{location}` (for regional secrets) -
   * `projects/{project}` (for global secrets)
   *
   * @var string
   */
  public $destinationSecretParent;
  /**
   * Optional. The resource name of the Cloud KMS CryptoKey to be used to
   * encrypt the Secret. Format: `projects/{project}/locations/{location}/keyRin
   * gs/{key_ring}/cryptoKeys/{crypto_key}`
   *
   * @var string
   */
  public $kmsKeyName;

  /**
   * Required. ID of the new Secret to be created from this backup. This must be
   * unique within the project. A secret ID is a string with a maximum length of
   * 255 characters and can contain uppercase and lowercase letters, numerals,
   * and the hyphen (`-`) and underscore (`_`) characters.
   *
   * @param string $destinationSecretId
   */
  public function setDestinationSecretId($destinationSecretId)
  {
    $this->destinationSecretId = $destinationSecretId;
  }
  /**
   * @return string
   */
  public function getDestinationSecretId()
  {
    return $this->destinationSecretId;
  }
  /**
   * Required. Parent of the new Secret to be created from this backup. Formats:
   * - `projects/{project}/locations/{location}` (for regional secrets) -
   * `projects/{project}` (for global secrets)
   *
   * @param string $destinationSecretParent
   */
  public function setDestinationSecretParent($destinationSecretParent)
  {
    $this->destinationSecretParent = $destinationSecretParent;
  }
  /**
   * @return string
   */
  public function getDestinationSecretParent()
  {
    return $this->destinationSecretParent;
  }
  /**
   * Optional. The resource name of the Cloud KMS CryptoKey to be used to
   * encrypt the Secret. Format: `projects/{project}/locations/{location}/keyRin
   * gs/{key_ring}/cryptoKeys/{crypto_key}`
   *
   * @param string $kmsKeyName
   */
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  /**
   * @return string
   */
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(RestoreBackupRequest::class, 'Google_Service_SecretManager_RestoreBackupRequest');
