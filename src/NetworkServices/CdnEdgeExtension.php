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

namespace Google\Service\NetworkServices;

class CdnEdgeExtension extends \Google\Collection
{
  protected $collection_key = 'extensionChains';
  /**
   * Output only. The timestamp when the resource was created.
   *
   * @var string
   */
  public $createTime;
  /**
   * Optional. A human-readable description of the resource.
   *
   * @var string
   */
  public $description;
  protected $extensionChainsType = ExtensionChain::class;
  protected $extensionChainsDataType = 'array';
  /**
   * Optional. Set of labels associated with the `CdnEdgeExtension` resource.
   * The format must comply with [the requirements for
   * labels](https://cloud.google.com/compute/docs/labeling-
   * resources#requirements) for Google Cloud resources.
   *
   * @var string[]
   */
  public $labels;
  /**
   * Required. Identifier. Name of the `CdnEdgeExtension` resource in the
   * following format: `projects/{project}/locations/{location}/cdnEdgeExtension
   * s/{cdn_edge_extension}`.
   *
   * @var string
   */
  public $name;
  protected $targetType = CdnEdgeExtensionTarget::class;
  protected $targetDataType = '';
  /**
   * Output only. The timestamp when the resource was updated.
   *
   * @var string
   */
  public $updateTime;

  /**
   * Output only. The timestamp when the resource was created.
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
   * Optional. A human-readable description of the resource.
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
   * Required. A set of ordered extension chains that contain the match
   * conditions and extensions to execute. Match conditions for each extension
   * chain are evaluated in sequence for a given request. The first extension
   * chain that has a condition that matches the request is executed. Any
   * subsequent extension chains do not execute. Limited to 5 extension chains
   * per resource.
   *
   * @param ExtensionChain[] $extensionChains
   */
  public function setExtensionChains($extensionChains)
  {
    $this->extensionChains = $extensionChains;
  }
  /**
   * @return ExtensionChain[]
   */
  public function getExtensionChains()
  {
    return $this->extensionChains;
  }
  /**
   * Optional. Set of labels associated with the `CdnEdgeExtension` resource.
   * The format must comply with [the requirements for
   * labels](https://cloud.google.com/compute/docs/labeling-
   * resources#requirements) for Google Cloud resources.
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
   * Required. Identifier. Name of the `CdnEdgeExtension` resource in the
   * following format: `projects/{project}/locations/{location}/cdnEdgeExtension
   * s/{cdn_edge_extension}`.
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
   * Required. Specifies the set of resources to which this extension will be
   * applied.
   *
   * @param CdnEdgeExtensionTarget $target
   */
  public function setTarget(CdnEdgeExtensionTarget $target)
  {
    $this->target = $target;
  }
  /**
   * @return CdnEdgeExtensionTarget
   */
  public function getTarget()
  {
    return $this->target;
  }
  /**
   * Output only. The timestamp when the resource was updated.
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
class_alias(CdnEdgeExtension::class, 'Google_Service_NetworkServices_CdnEdgeExtension');
