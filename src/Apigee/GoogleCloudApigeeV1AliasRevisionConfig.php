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

class GoogleCloudApigeeV1AliasRevisionConfig extends \Google\Model
{
  /**
   * Alias type is not specified.
   */
  public const TYPE_ALIAS_TYPE_UNSPECIFIED = 'ALIAS_TYPE_UNSPECIFIED';
  /**
   * Certificate.
   */
  public const TYPE_CERT = 'CERT';
  /**
   * Key/certificate pair.
   */
  public const TYPE_KEY_CERT = 'KEY_CERT';
  /**
   * Location of the certificate-only file for an alias whose private key is
   * provisioned in the hybrid runtime cluster (`key_ref` set, `cert_ref`
   * empty). `location` is empty for such aliases.
   *
   * @var string
   */
  public $certLocation;
  /**
   * Reference to the certificate chain provisioned in the hybrid runtime
   * cluster, in the same form as `key_ref`. When set, `location` and
   * `cert_location` are empty and the runtime loads the certificate locally.
   *
   * @var string
   */
  public $certRef;
  /**
   * Reference to the private key provisioned in the hybrid runtime cluster, in
   * the form `NAME`, `k8s://NAME`, `csi://NAME` or `file:PATH`. When set,
   * `location` is empty and the runtime pairs the locally provisioned key with
   * the certificate at `cert_location`, or with `cert_ref` if that is set.
   *
   * @var string
   */
  public $keyRef;
  /**
   * Location of the alias file. For example, a Google Cloud Storage URI. Set
   * only for aliases without `key_ref` or `cert_ref`.
   *
   * @var string
   */
  public $location;
  /**
   * Name of the alias revision included in the keystore in the following
   * format: `organizations/{org}/environments/{env}/keystores/{keystore}/aliase
   * s/{alias}/revisions/{rev}`
   *
   * @var string
   */
  public $name;
  /**
   * Type of alias.
   *
   * @var string
   */
  public $type;

  /**
   * Location of the certificate-only file for an alias whose private key is
   * provisioned in the hybrid runtime cluster (`key_ref` set, `cert_ref`
   * empty). `location` is empty for such aliases.
   *
   * @param string $certLocation
   */
  public function setCertLocation($certLocation)
  {
    $this->certLocation = $certLocation;
  }
  /**
   * @return string
   */
  public function getCertLocation()
  {
    return $this->certLocation;
  }
  /**
   * Reference to the certificate chain provisioned in the hybrid runtime
   * cluster, in the same form as `key_ref`. When set, `location` and
   * `cert_location` are empty and the runtime loads the certificate locally.
   *
   * @param string $certRef
   */
  public function setCertRef($certRef)
  {
    $this->certRef = $certRef;
  }
  /**
   * @return string
   */
  public function getCertRef()
  {
    return $this->certRef;
  }
  /**
   * Reference to the private key provisioned in the hybrid runtime cluster, in
   * the form `NAME`, `k8s://NAME`, `csi://NAME` or `file:PATH`. When set,
   * `location` is empty and the runtime pairs the locally provisioned key with
   * the certificate at `cert_location`, or with `cert_ref` if that is set.
   *
   * @param string $keyRef
   */
  public function setKeyRef($keyRef)
  {
    $this->keyRef = $keyRef;
  }
  /**
   * @return string
   */
  public function getKeyRef()
  {
    return $this->keyRef;
  }
  /**
   * Location of the alias file. For example, a Google Cloud Storage URI. Set
   * only for aliases without `key_ref` or `cert_ref`.
   *
   * @param string $location
   */
  public function setLocation($location)
  {
    $this->location = $location;
  }
  /**
   * @return string
   */
  public function getLocation()
  {
    return $this->location;
  }
  /**
   * Name of the alias revision included in the keystore in the following
   * format: `organizations/{org}/environments/{env}/keystores/{keystore}/aliase
   * s/{alias}/revisions/{rev}`
   *
   * @param string $name
   */
  public function setName($name)
  {
    $this->name = $name;
  }
  /**
   * @return string
   */
  public function getName()
  {
    return $this->name;
  }
  /**
   * Type of alias.
   *
   * Accepted values: ALIAS_TYPE_UNSPECIFIED, CERT, KEY_CERT
   *
   * @param self::TYPE_* $type
   */
  public function setType($type)
  {
    $this->type = $type;
  }
  /**
   * @return self::TYPE_*
   */
  public function getType()
  {
    return $this->type;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudApigeeV1AliasRevisionConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1AliasRevisionConfig');
