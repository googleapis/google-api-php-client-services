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

class Kernel extends \Google\Model
{
  /**
   * Not used.
   */
  public const LANGUAGE_LANGUAGE_UNSPECIFIED = 'LANGUAGE_UNSPECIFIED';
  /**
   * Python.
   */
  public const LANGUAGE_PYTHON = 'PYTHON';
  /**
   * R.
   */
  public const LANGUAGE_R = 'R';
  /**
   * Scala.
   */
  public const LANGUAGE_SCALA = 'SCALA';
  /**
   * Julia.
   */
  public const LANGUAGE_JULIA = 'JULIA';
  /**
   * Any other language.
   */
  public const LANGUAGE_OTHER_LANGUAGE = 'OTHER_LANGUAGE';
  /**
   * Not used.
   */
  public const ORIGIN_ORIGIN_UNSPECIFIED = 'ORIGIN_UNSPECIFIED';
  /**
   * The kernel spec ships with the Workbench image.
   */
  public const ORIGIN_IMAGE_PROVIDED = 'IMAGE_PROVIDED';
  /**
   * The kernel spec was added on the instance.
   */
  public const ORIGIN_USER_CREATED = 'USER_CREATED';
  /**
   * A Dataproc cluster runs the kernel.
   */
  public const ORIGIN_DATAPROC_CLUSTER = 'DATAPROC_CLUSTER';
  /**
   * Dataproc Serverless runs the kernel.
   */
  public const ORIGIN_DATAPROC_SERVERLESS = 'DATAPROC_SERVERLESS';
  /**
   * The kernel runs remotely somewhere else.
   */
  public const ORIGIN_OTHER_REMOTE = 'OTHER_REMOTE';
  /**
   * Optional. The kernel's language.
   *
   * @var string
   */
  public $language;
  /**
   * Optional. Where the kernel spec comes from.
   *
   * @var string
   */
  public $origin;

  /**
   * Optional. The kernel's language.
   *
   * Accepted values: LANGUAGE_UNSPECIFIED, PYTHON, R, SCALA, JULIA,
   * OTHER_LANGUAGE
   *
   * @param self::LANGUAGE_* $language
   */
  public function setLanguage($language)
  {
    $this->language = $language;
  }
  /**
   * @return self::LANGUAGE_*
   */
  public function getLanguage()
  {
    return $this->language;
  }
  /**
   * Optional. Where the kernel spec comes from.
   *
   * Accepted values: ORIGIN_UNSPECIFIED, IMAGE_PROVIDED, USER_CREATED,
   * DATAPROC_CLUSTER, DATAPROC_SERVERLESS, OTHER_REMOTE
   *
   * @param self::ORIGIN_* $origin
   */
  public function setOrigin($origin)
  {
    $this->origin = $origin;
  }
  /**
   * @return self::ORIGIN_*
   */
  public function getOrigin()
  {
    return $this->origin;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Kernel::class, 'Google_Service_AIPlatformNotebooks_Kernel');
