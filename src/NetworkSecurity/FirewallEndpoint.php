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

namespace Google\Service\NetworkSecurity;

class FirewallEndpoint extends \Google\Collection
{
  /**
   * Not set.
   */
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  /**
   * Being created.
   */
  public const STATE_CREATING = 'CREATING';
  /**
   * Processing configuration updates.
   */
  public const STATE_ACTIVE = 'ACTIVE';
  /**
   * Being deleted.
   */
  public const STATE_DELETING = 'DELETING';
  /**
   * Down or in an error state.
   */
  public const STATE_INACTIVE = 'INACTIVE';
  protected $collection_key = 'associations';
  /**
   * Output only. Deprecated: Use the `network` field in the `associations`
   * message instead. List of networks that are associated with this endpoint in
   * the local zone. This is a projection of the firewall endpoint association
   * resources pointing at this endpoint. A network only appears in this list
   * after traffic routing is fully configured. Format:
   * `projects/{project}/global/networks/{name}`.
   *
   * @deprecated
   * @var string[]
   */
  public $associatedNetworks;
  protected $associationsType = FirewallEndpointAssociationReference::class;
  protected $associationsDataType = 'array';
  /**
   * Optional. Project to charge for the deployed firewall endpoint. This field
   * must be specified when creating the endpoint in the organization scope, and
   * should be omitted otherwise.
   *
   * @var string
   */
  public $billingProjectId;
  /**
   * Output only. Create timestamp.
   *
   * @var string
   */
  public $createTime;
  /**
   * Optional. Description of the firewall endpoint. The maximum length is 2048
   * characters.
   *
   * @var string
   */
  public $description;
  protected $endpointSettingsType = FirewallEndpointEndpointSettings::class;
  protected $endpointSettingsDataType = '';
  /**
   * Optional. Immutable. The resource name of the KMS key used for CMEK
   * encryption. If no key is specified, Google-managed encryption keys are
   * used. The key must be in the same region as the endpoint. Format: `projects
   * /{project}/locations/{location}/keyRings/{key_ring}/cryptoKeys/{key}`.
   *
   * @var string
   */
  public $kmsKey;
  /**
   * Optional. Labels as key-value pairs.
   *
   * @var string[]
   */
  public $labels;
  /**
   * Immutable. Identifier. The name of the resource.
   *
   * @var string
   */
  public $name;
  /**
   * Output only. Whether reconciling is in progress, recommended per
   * https://google.aip.dev/128.
   *
   * @var bool
   */
  public $reconciling;
  /**
   * Output only. Reserved for future use.
   *
   * @var bool
   */
  public $satisfiesPzi;
  /**
   * Output only. Reserved for future use.
   *
   * @var bool
   */
  public $satisfiesPzs;
  /**
   * Output only. Current state of the endpoint.
   *
   * @var string
   */
  public $state;
  /**
   * Output only. Update timestamp.
   *
   * @var string
   */
  public $updateTime;
  protected $wildfireSettingsType = FirewallEndpointWildfireSettings::class;
  protected $wildfireSettingsDataType = '';

  /**
   * Output only. Deprecated: Use the `network` field in the `associations`
   * message instead. List of networks that are associated with this endpoint in
   * the local zone. This is a projection of the firewall endpoint association
   * resources pointing at this endpoint. A network only appears in this list
   * after traffic routing is fully configured. Format:
   * `projects/{project}/global/networks/{name}`.
   *
   * @deprecated
   * @param string[] $associatedNetworks
   */
  public function setAssociatedNetworks($associatedNetworks)
  {
    $this->associatedNetworks = $associatedNetworks;
  }
  /**
   * @deprecated
   * @return string[]
   */
  public function getAssociatedNetworks()
  {
    return $this->associatedNetworks;
  }
  /**
   * Output only. List of firewall endpoint association resources that are
   * associated with this endpoint. An association only appears in this list
   * after traffic routing is fully configured.
   *
   * @param FirewallEndpointAssociationReference[] $associations
   */
  public function setAssociations($associations)
  {
    $this->associations = $associations;
  }
  /**
   * @return FirewallEndpointAssociationReference[]
   */
  public function getAssociations()
  {
    return $this->associations;
  }
  /**
   * Optional. Project to charge for the deployed firewall endpoint. This field
   * must be specified when creating the endpoint in the organization scope, and
   * should be omitted otherwise.
   *
   * @param string $billingProjectId
   */
  public function setBillingProjectId($billingProjectId)
  {
    $this->billingProjectId = $billingProjectId;
  }
  /**
   * @return string
   */
  public function getBillingProjectId()
  {
    return $this->billingProjectId;
  }
  /**
   * Output only. Create timestamp.
   *
   * @param string $createTime
   */
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  /**
   * @return string
   */
  public function getCreateTime()
  {
    return $this->createTime;
  }
  /**
   * Optional. Description of the firewall endpoint. The maximum length is 2048
   * characters.
   *
   * @param string $description
   */
  public function setDescription($description)
  {
    $this->description = $description;
  }
  /**
   * @return string
   */
  public function getDescription()
  {
    return $this->description;
  }
  /**
   * Optional. Settings for the endpoint.
   *
   * @param FirewallEndpointEndpointSettings $endpointSettings
   */
  public function setEndpointSettings(FirewallEndpointEndpointSettings $endpointSettings)
  {
    $this->endpointSettings = $endpointSettings;
  }
  /**
   * @return FirewallEndpointEndpointSettings
   */
  public function getEndpointSettings()
  {
    return $this->endpointSettings;
  }
  /**
   * Optional. Immutable. The resource name of the KMS key used for CMEK
   * encryption. If no key is specified, Google-managed encryption keys are
   * used. The key must be in the same region as the endpoint. Format: `projects
   * /{project}/locations/{location}/keyRings/{key_ring}/cryptoKeys/{key}`.
   *
   * @param string $kmsKey
   */
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  /**
   * @return string
   */
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  /**
   * Optional. Labels as key-value pairs.
   *
   * @param string[] $labels
   */
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  /**
   * @return string[]
   */
  public function getLabels()
  {
    return $this->labels;
  }
  /**
   * Immutable. Identifier. The name of the resource.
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
   * Output only. Whether reconciling is in progress, recommended per
   * https://google.aip.dev/128.
   *
   * @param bool $reconciling
   */
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  /**
   * @return bool
   */
  public function getReconciling()
  {
    return $this->reconciling;
  }
  /**
   * Output only. Reserved for future use.
   *
   * @param bool $satisfiesPzi
   */
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  /**
   * @return bool
   */
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  /**
   * Output only. Reserved for future use.
   *
   * @param bool $satisfiesPzs
   */
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  /**
   * @return bool
   */
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  /**
   * Output only. Current state of the endpoint.
   *
   * Accepted values: STATE_UNSPECIFIED, CREATING, ACTIVE, DELETING, INACTIVE
   *
   * @param self::STATE_* $state
   */
  public function setState($state)
  {
    $this->state = $state;
  }
  /**
   * @return self::STATE_*
   */
  public function getState()
  {
    return $this->state;
  }
  /**
   * Output only. Update timestamp.
   *
   * @param string $updateTime
   */
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  /**
   * @return string
   */
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  /**
   * Optional. Settings for Advanced malware sandbox (WildFire) analysis.
   *
   * @param FirewallEndpointWildfireSettings $wildfireSettings
   */
  public function setWildfireSettings(FirewallEndpointWildfireSettings $wildfireSettings)
  {
    $this->wildfireSettings = $wildfireSettings;
  }
  /**
   * @return FirewallEndpointWildfireSettings
   */
  public function getWildfireSettings()
  {
    return $this->wildfireSettings;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(FirewallEndpoint::class, 'Google_Service_NetworkSecurity_FirewallEndpoint');
