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

namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaDynamicTool extends \Google\Model
{
  /**
   * Optional. The description of the tool.
   *
   * @var string
   */
  public $description;
  /**
   * Optional. The display name of the tool.
   *
   * @var string
   */
  public $displayName;
  /**
   * Optional. Whether the tool is enabled. Because this is a proto3 `bool`,
   * omitting it defaults to `false` (disabled), so callers declaring tools must
   * pass `enabled: true` explicitly for the tool to be active.
   *
   * @var bool
   */
  public $enabled;
  /**
   * Required. The name of the tool.
   *
   * @var string
   */
  public $name;
  /**
   * Optional. Indicates whether the tool is read-only and does not perform
   * write operations.
   *
   * @var bool
   */
  public $readonly;

  /**
   * Optional. The description of the tool.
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
   * Optional. The display name of the tool.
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
   * Optional. Whether the tool is enabled. Because this is a proto3 `bool`,
   * omitting it defaults to `false` (disabled), so callers declaring tools must
   * pass `enabled: true` explicitly for the tool to be active.
   *
   * @param bool $enabled
   */
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  /**
   * @return bool
   */
  public function getEnabled()
  {
    return $this->enabled;
  }
  /**
   * Required. The name of the tool.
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
   * Optional. Indicates whether the tool is read-only and does not perform
   * write operations.
   *
   * @param bool $readonly
   */
  public function setReadonly($readonly)
  {
    $this->readonly = $readonly;
  }
  /**
   * @return bool
   */
  public function getReadonly()
  {
    return $this->readonly;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDiscoveryengineV1alphaDynamicTool::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaDynamicTool');
