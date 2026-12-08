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

class RuntimeSession extends \Google\Model
{
  /**
   * Not used.
   */
  public const END_REASON_END_REASON_UNSPECIFIED = 'END_REASON_UNSPECIFIED';
  /**
   * The session closed while Jupyter Server kept running.
   */
  public const END_REASON_SHUT_DOWN = 'SHUT_DOWN';
  /**
   * Jupyter Server stopped.
   */
  public const END_REASON_SERVER_STOPPED = 'SERVER_STOPPED';
  /**
   * Not used.
   */
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  /**
   * A notebook.
   */
  public const TYPE_NOTEBOOK = 'NOTEBOOK';
  /**
   * A console.
   */
  public const TYPE_CONSOLE = 'CONSOLE';
  /**
   * Anything else.
   */
  public const TYPE_OTHER_TYPE = 'OTHER_TYPE';
  /**
   * Optional. How long the session lasted, in milliseconds.
   *
   * @var string
   */
  public $durationMs;
  /**
   * Optional. Why the session ended.
   *
   * @var string
   */
  public $endReason;
  protected $kernelType = Kernel::class;
  protected $kernelDataType = '';
  /**
   * Optional. What the session connects to the kernel.
   *
   * @var string
   */
  public $type;

  /**
   * Optional. How long the session lasted, in milliseconds.
   *
   * @param string $durationMs
   */
  public function setDurationMs($durationMs)
  {
    $this->durationMs = $durationMs;
  }
  /**
   * @return string
   */
  public function getDurationMs()
  {
    return $this->durationMs;
  }
  /**
   * Optional. Why the session ended.
   *
   * Accepted values: END_REASON_UNSPECIFIED, SHUT_DOWN, SERVER_STOPPED
   *
   * @param self::END_REASON_* $endReason
   */
  public function setEndReason($endReason)
  {
    $this->endReason = $endReason;
  }
  /**
   * @return self::END_REASON_*
   */
  public function getEndReason()
  {
    return $this->endReason;
  }
  /**
   * Optional. The kernel when the session ended.
   *
   * @param Kernel $kernel
   */
  public function setKernel(Kernel $kernel)
  {
    $this->kernel = $kernel;
  }
  /**
   * @return Kernel
   */
  public function getKernel()
  {
    return $this->kernel;
  }
  /**
   * Optional. What the session connects to the kernel.
   *
   * Accepted values: TYPE_UNSPECIFIED, NOTEBOOK, CONSOLE, OTHER_TYPE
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
class_alias(RuntimeSession::class, 'Google_Service_AIPlatformNotebooks_RuntimeSession');
