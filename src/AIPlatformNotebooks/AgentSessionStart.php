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

namespace Google\Service\AIPlatformNotebooks;

class AgentSessionStart extends \Google\Model
{
  /**
   * Not used.
   */
  public const AGENT_AGENT_UNSPECIFIED = 'AGENT_UNSPECIFIED';
  /**
   * The Antigravity CLI.
   */
  public const AGENT_ANTIGRAVITY = 'ANTIGRAVITY';
  /**
   * Not used.
   */
  public const SURFACE_SURFACE_UNSPECIFIED = 'SURFACE_UNSPECIFIED';
  /**
   * An interactive session in a terminal.
   */
  public const SURFACE_TERMINAL = 'TERMINAL';
  /**
   * A single request without the interactive interface.
   */
  public const SURFACE_NON_INTERACTIVE = 'NON_INTERACTIVE';
  /**
   * A notebook cell that runs the %%agy magic.
   */
  public const SURFACE_NOTEBOOK_MAGIC = 'NOTEBOOK_MAGIC';
  /**
   * Required. The agent.
   *
   * @var string
   */
  public $agent;
  /**
   * Required. Where the user started the session.
   *
   * @var string
   */
  public $surface;

  /**
   * Required. The agent.
   *
   * Accepted values: AGENT_UNSPECIFIED, ANTIGRAVITY
   *
   * @param self::AGENT_* $agent
   */
  public function setAgent($agent)
  {
    $this->agent = $agent;
  }
  /**
   * @return self::AGENT_*
   */
  public function getAgent()
  {
    return $this->agent;
  }
  /**
   * Required. Where the user started the session.
   *
   * Accepted values: SURFACE_UNSPECIFIED, TERMINAL, NON_INTERACTIVE,
   * NOTEBOOK_MAGIC
   *
   * @param self::SURFACE_* $surface
   */
  public function setSurface($surface)
  {
    $this->surface = $surface;
  }
  /**
   * @return self::SURFACE_*
   */
  public function getSurface()
  {
    return $this->surface;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(AgentSessionStart::class, 'Google_Service_AIPlatformNotebooks_AgentSessionStart');
