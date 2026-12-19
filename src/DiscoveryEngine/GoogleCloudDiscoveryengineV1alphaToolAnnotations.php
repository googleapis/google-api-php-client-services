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

class GoogleCloudDiscoveryengineV1alphaToolAnnotations extends \Google\Model
{
  /**
   * Meaningful only when `read_only_hint` is false.
   *
   * @var bool
   */
  public $destructiveHint;
  /**
   * Repeated calls with the same arguments have no additional effect.
   *
   * @var bool
   */
  public $idempotentHint;
  /**
   * The tool interacts with an open world of external entities.
   *
   * @var bool
   */
  public $openWorldHint;
  /**
   * Presence-tracked: unset means the surface said nothing, not false.
   *
   * @var bool
   */
  public $readOnlyHint;
  /**
   * Human-readable title for the tool.
   *
   * @var string
   */
  public $title;

  /**
   * Meaningful only when `read_only_hint` is false.
   *
   * @param bool $destructiveHint
   */
  public function setDestructiveHint($destructiveHint)
  {
    $this->destructiveHint = $destructiveHint;
  }
  /**
   * @return bool
   */
  public function getDestructiveHint()
  {
    return $this->destructiveHint;
  }
  /**
   * Repeated calls with the same arguments have no additional effect.
   *
   * @param bool $idempotentHint
   */
  public function setIdempotentHint($idempotentHint)
  {
    $this->idempotentHint = $idempotentHint;
  }
  /**
   * @return bool
   */
  public function getIdempotentHint()
  {
    return $this->idempotentHint;
  }
  /**
   * The tool interacts with an open world of external entities.
   *
   * @param bool $openWorldHint
   */
  public function setOpenWorldHint($openWorldHint)
  {
    $this->openWorldHint = $openWorldHint;
  }
  /**
   * @return bool
   */
  public function getOpenWorldHint()
  {
    return $this->openWorldHint;
  }
  /**
   * Presence-tracked: unset means the surface said nothing, not false.
   *
   * @param bool $readOnlyHint
   */
  public function setReadOnlyHint($readOnlyHint)
  {
    $this->readOnlyHint = $readOnlyHint;
  }
  /**
   * @return bool
   */
  public function getReadOnlyHint()
  {
    return $this->readOnlyHint;
  }
  /**
   * Human-readable title for the tool.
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
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDiscoveryengineV1alphaToolAnnotations::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaToolAnnotations');
