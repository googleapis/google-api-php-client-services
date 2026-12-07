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

namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1EntryLinkType extends \Google\Collection
{
  protected $collection_key = 'requiredAspects';
  protected $authorizationType = GoogleCloudDataplexV1EntryLinkTypeAuthorization::class;
  protected $authorizationDataType = '';
  /**
   * Output only. The time when the EntryLinkType was created.
   *
   * @var string
   */
  public $createTime;
  /**
   * Optional. Description of the EntryLinkType.
   *
   * @var string
   */
  public $description;
  protected $directedType = GoogleCloudDataplexV1EntryLinkTypeDirectedConfig::class;
  protected $directedDataType = '';
  /**
   * Optional. The display name of the EntryLinkType.
   *
   * @var string
   */
  public $displayName;
  /**
   * This checksum is computed by the service, and might be sent on update and
   * delete requests to ensure the client has an up-to-date value before
   * proceeding.
   *
   * @var string
   */
  public $etag;
  /**
   * Optional. User-defined labels for the EntryLinkType.
   *
   * @var string[]
   */
  public $labels;
  /**
   * Output only. Immutable. Identifier. The relative resource name of
   * EntryLinkType, of the form: projects/{project_number}/locations/{location_i
   * d}/entryLinkTypes/{entry_link_type}.
   *
   * @var string
   */
  public $name;
  protected $requiredAspectsType = GoogleCloudDataplexV1EntryLinkTypeAspectInfo::class;
  protected $requiredAspectsDataType = 'array';
  /**
   * Output only. System generated globally unique ID for the EntryLinkType.
   * This ID will be different if the EntryLinkType is deleted and re-created
   * with the same name.
   *
   * @var string
   */
  public $uid;
  protected $undirectedType = GoogleCloudDataplexV1EntryLinkTypeUndirectedConfig::class;
  protected $undirectedDataType = '';
  /**
   * Output only. The time when the EntryLinkType was last updated.
   *
   * @var string
   */
  public $updateTime;

  /**
   * Optional. Immutable. Authorization defined for this type.
   *
   * @param GoogleCloudDataplexV1EntryLinkTypeAuthorization $authorization
   */
  public function setAuthorization(GoogleCloudDataplexV1EntryLinkTypeAuthorization $authorization)
  {
    $this->authorization = $authorization;
  }
  /**
   * @return GoogleCloudDataplexV1EntryLinkTypeAuthorization
   */
  public function getAuthorization()
  {
    return $this->authorization;
  }
  /**
   * Output only. The time when the EntryLinkType was created.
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
   * Optional. Description of the EntryLinkType.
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
   * Defines the configuration of a directional EntryLinkType.
   *
   * @param GoogleCloudDataplexV1EntryLinkTypeDirectedConfig $directed
   */
  public function setDirected(GoogleCloudDataplexV1EntryLinkTypeDirectedConfig $directed)
  {
    $this->directed = $directed;
  }
  /**
   * @return GoogleCloudDataplexV1EntryLinkTypeDirectedConfig
   */
  public function getDirected()
  {
    return $this->directed;
  }
  /**
   * Optional. The display name of the EntryLinkType.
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
   * This checksum is computed by the service, and might be sent on update and
   * delete requests to ensure the client has an up-to-date value before
   * proceeding.
   *
   * @param string $etag
   */
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  /**
   * @return string
   */
  public function getEtag()
  {
    return $this->etag;
  }
  /**
   * Optional. User-defined labels for the EntryLinkType.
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
   * Output only. Immutable. Identifier. The relative resource name of
   * EntryLinkType, of the form: projects/{project_number}/locations/{location_i
   * d}/entryLinkTypes/{entry_link_type}.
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
   * List of AspectInfo containing the resource names of Aspect Types that are
   * considered required for entry links of this type. Currently, only a single
   * Dataplex-owned Aspect Type is allowed.
   *
   * @param GoogleCloudDataplexV1EntryLinkTypeAspectInfo[] $requiredAspects
   */
  public function setRequiredAspects($requiredAspects)
  {
    $this->requiredAspects = $requiredAspects;
  }
  /**
   * @return GoogleCloudDataplexV1EntryLinkTypeAspectInfo[]
   */
  public function getRequiredAspects()
  {
    return $this->requiredAspects;
  }
  /**
   * Output only. System generated globally unique ID for the EntryLinkType.
   * This ID will be different if the EntryLinkType is deleted and re-created
   * with the same name.
   *
   * @param string $uid
   */
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  /**
   * @return string
   */
  public function getUid()
  {
    return $this->uid;
  }
  /**
   * Defines the configuration of a non-directional EntryLinkType.
   *
   * @param GoogleCloudDataplexV1EntryLinkTypeUndirectedConfig $undirected
   */
  public function setUndirected(GoogleCloudDataplexV1EntryLinkTypeUndirectedConfig $undirected)
  {
    $this->undirected = $undirected;
  }
  /**
   * @return GoogleCloudDataplexV1EntryLinkTypeUndirectedConfig
   */
  public function getUndirected()
  {
    return $this->undirected;
  }
  /**
   * Output only. The time when the EntryLinkType was last updated.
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
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDataplexV1EntryLinkType::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1EntryLinkType');
