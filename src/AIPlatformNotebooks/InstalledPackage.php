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

class InstalledPackage extends \Google\Model
{
  /**
   * Not used.
   */
  public const MANAGER_MANAGER_UNSPECIFIED = 'MANAGER_UNSPECIFIED';
  /**
   * pip.
   */
  public const MANAGER_PIP = 'PIP';
  /**
   * conda, mamba or micromamba.
   */
  public const MANAGER_CONDA = 'CONDA';
  /**
   * R's own installer.
   */
  public const MANAGER_R = 'R';
  /**
   * Any other package manager.
   */
  public const MANAGER_OTHER_MANAGER = 'OTHER_MANAGER';
  /**
   * Optional. The package manager that installed the package.
   *
   * @var string
   */
  public $manager;
  /**
   * Optional. The package name.
   *
   * @var string
   */
  public $name;
  /**
   * Optional. The public release version.
   *
   * @var string
   */
  public $version;

  /**
   * Optional. The package manager that installed the package.
   *
   * Accepted values: MANAGER_UNSPECIFIED, PIP, CONDA, R, OTHER_MANAGER
   *
   * @param self::MANAGER_* $manager
   */
  public function setManager($manager)
  {
    $this->manager = $manager;
  }
  /**
   * @return self::MANAGER_*
   */
  public function getManager()
  {
    return $this->manager;
  }
  /**
   * Optional. The package name.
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
   * Optional. The public release version.
   *
   * @param string $version
   */
  public function setVersion($version)
  {
    $this->version = $version;
  }
  /**
   * @return string
   */
  public function getVersion()
  {
    return $this->version;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(InstalledPackage::class, 'Google_Service_AIPlatformNotebooks_InstalledPackage');
