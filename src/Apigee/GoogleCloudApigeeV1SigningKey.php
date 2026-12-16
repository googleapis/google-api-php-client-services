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

namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SigningKey extends \Google\Model
{
  /**
   * Not specified. Rejected.
   */
  public const ALGORITHM_ALGORITHM_UNSPECIFIED = 'ALGORITHM_UNSPECIFIED';
  /**
   * RSASSA-PKCS1-v1_5 with SHA-256.
   */
  public const ALGORITHM_RS256 = 'RS256';
  /**
   * ECDSA P-256 with SHA-256.
   */
  public const ALGORITHM_ES256 = 'ES256';
  /**
   * RSASSA-PSS with SHA-256.
   */
  public const ALGORITHM_PS256 = 'PS256';
  /**
   * Required. The JWS signing algorithm. Must match the key version.
   *
   * @var string
   */
  public $algorithm;
  /**
   * Required. Format:
   * `projects/locations/keyRings/cryptoKeys/cryptoKeyVersions`.
   *
   * @var string
   */
  public $kmsKeyVersion;
  /**
   * Optional. SHA-256 certificate thumbprint, sent as the JWS `x5t#S256`
   * header. Required by Microsoft Entra ID.
   *
   * @var string
   */
  public $x5tS256;

  /**
   * Required. The JWS signing algorithm. Must match the key version.
   *
   * Accepted values: ALGORITHM_UNSPECIFIED, RS256, ES256, PS256
   *
   * @param self::ALGORITHM_* $algorithm
   */
  public function setAlgorithm($algorithm)
  {
    $this->algorithm = $algorithm;
  }
  /**
   * @return self::ALGORITHM_*
   */
  public function getAlgorithm()
  {
    return $this->algorithm;
  }
  /**
   * Required. Format:
   * `projects/locations/keyRings/cryptoKeys/cryptoKeyVersions`.
   *
   * @param string $kmsKeyVersion
   */
  public function setKmsKeyVersion($kmsKeyVersion)
  {
    $this->kmsKeyVersion = $kmsKeyVersion;
  }
  /**
   * @return string
   */
  public function getKmsKeyVersion()
  {
    return $this->kmsKeyVersion;
  }
  /**
   * Optional. SHA-256 certificate thumbprint, sent as the JWS `x5t#S256`
   * header. Required by Microsoft Entra ID.
   *
   * @param string $x5tS256
   */
  public function setX5tS256($x5tS256)
  {
    $this->x5tS256 = $x5tS256;
  }
  /**
   * @return string
   */
  public function getX5tS256()
  {
    return $this->x5tS256;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudApigeeV1SigningKey::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SigningKey');
