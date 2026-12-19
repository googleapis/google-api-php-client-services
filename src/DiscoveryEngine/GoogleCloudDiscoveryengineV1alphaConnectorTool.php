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

class GoogleCloudDiscoveryengineV1alphaConnectorTool extends \Google\Model
{
  /**
   * Unset. Treated as the default: `HITL_MODE_DISABLED` when the tool only
   * reads, else `HITL_MODE_IF_UNSAFE`. A tool the admin disallows has no mode.
   */
  public const HITL_MODE_HITL_MODE_UNSPECIFIED = 'HITL_MODE_UNSPECIFIED';
  /**
   * The agent may call the tool without asking.
   */
  public const HITL_MODE_HITL_MODE_DISABLED = 'HITL_MODE_DISABLED';
  /**
   * The user is asked before each call.
   */
  public const HITL_MODE_HITL_MODE_ALWAYS = 'HITL_MODE_ALWAYS';
  /**
   * The agent's guardian judges each call: one it judges safe runs, and one it
   * judges unsafe is refused or sent to the user. Where no guardian runs, the
   * user is asked before each call.
   */
  public const HITL_MODE_HITL_MODE_IF_UNSAFE = 'HITL_MODE_IF_UNSAFE';
  protected $annotationsType = GoogleCloudDiscoveryengineV1alphaToolAnnotations::class;
  protected $annotationsDataType = '';
  /**
   * Output only. Whether the connector offers the tool: a registry action
   * listed in BAPConfig.enabled_actions or read-only and always on, a runtime
   * tool whose DynamicTool.enabled is set, or a custom tool the connector
   * lists. Only an available tool can be updated.
   *
   * @var bool
   */
  public $available;
  /**
   * Optional. Whether agents may call the tool: true while the tool is
   * available and the admin allows it. On update, sets whether the admin allows
   * it.
   *
   * @var bool
   */
  public $enabled;
  /**
   * Optional. When the user must approve a call to the tool: the admin's
   * choice, or the default (`HITL_MODE_DISABLED` when the tool only reads, else
   * `HITL_MODE_IF_UNSAFE`) when there is none. The mode is
   * `HITL_MODE_UNSPECIFIED` while the admin disallows the tool. On update, sets
   * the admin's choice, and `HITL_MODE_UNSPECIFIED` restores the default; an
   * update that disallows the tool clears it.
   *
   * @var string
   */
  public $hitlMode;
  /**
   * Output only. One-line description of the tool, from the same source as
   * title. Empty when neither source has one.
   *
   * @var string
   */
  public $shortDescription;
  /**
   * Output only. Display name of the tool, from the connector registry or, for
   * a tool the registry does not declare, from the connector's runtime tool
   * list. Equal to tool_name when neither has one.
   *
   * @var string
   */
  public $title;
  /**
   * Required. System name of the tool, e.g. "create_issue".
   *
   * @var string
   */
  public $toolName;

  /**
   * Output only. The tool's behavior hints. Unset means not declared, which
   * permission defaults treat as mutating.
   *
   * @param GoogleCloudDiscoveryengineV1alphaToolAnnotations $annotations
   */
  public function setAnnotations(GoogleCloudDiscoveryengineV1alphaToolAnnotations $annotations)
  {
    $this->annotations = $annotations;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaToolAnnotations
   */
  public function getAnnotations()
  {
    return $this->annotations;
  }
  /**
   * Output only. Whether the connector offers the tool: a registry action
   * listed in BAPConfig.enabled_actions or read-only and always on, a runtime
   * tool whose DynamicTool.enabled is set, or a custom tool the connector
   * lists. Only an available tool can be updated.
   *
   * @param bool $available
   */
  public function setAvailable($available)
  {
    $this->available = $available;
  }
  /**
   * @return bool
   */
  public function getAvailable()
  {
    return $this->available;
  }
  /**
   * Optional. Whether agents may call the tool: true while the tool is
   * available and the admin allows it. On update, sets whether the admin allows
   * it.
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
   * Optional. When the user must approve a call to the tool: the admin's
   * choice, or the default (`HITL_MODE_DISABLED` when the tool only reads, else
   * `HITL_MODE_IF_UNSAFE`) when there is none. The mode is
   * `HITL_MODE_UNSPECIFIED` while the admin disallows the tool. On update, sets
   * the admin's choice, and `HITL_MODE_UNSPECIFIED` restores the default; an
   * update that disallows the tool clears it.
   *
   * Accepted values: HITL_MODE_UNSPECIFIED, HITL_MODE_DISABLED,
   * HITL_MODE_ALWAYS, HITL_MODE_IF_UNSAFE
   *
   * @param self::HITL_MODE_* $hitlMode
   */
  public function setHitlMode($hitlMode)
  {
    $this->hitlMode = $hitlMode;
  }
  /**
   * @return self::HITL_MODE_*
   */
  public function getHitlMode()
  {
    return $this->hitlMode;
  }
  /**
   * Output only. One-line description of the tool, from the same source as
   * title. Empty when neither source has one.
   *
   * @param string $shortDescription
   */
  public function setShortDescription($shortDescription)
  {
    $this->shortDescription = $shortDescription;
  }
  /**
   * @return string
   */
  public function getShortDescription()
  {
    return $this->shortDescription;
  }
  /**
   * Output only. Display name of the tool, from the connector registry or, for
   * a tool the registry does not declare, from the connector's runtime tool
   * list. Equal to tool_name when neither has one.
   *
   * @param string $title
   */
  public function setTitle($title)
  {
    $this->title = $title;
  }
  /**
   * @return string
   */
  public function getTitle()
  {
    return $this->title;
  }
  /**
   * Required. System name of the tool, e.g. "create_issue".
   *
   * @param string $toolName
   */
  public function setToolName($toolName)
  {
    $this->toolName = $toolName;
  }
  /**
   * @return string
   */
  public function getToolName()
  {
    return $this->toolName;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDiscoveryengineV1alphaConnectorTool::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaConnectorTool');
