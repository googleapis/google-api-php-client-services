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

namespace Google\Service\Walletobjects;

class Metric extends \Google\Model
{
  /**
   * The number of objects created.
   *
   * @var string
   */
  public $objectsCreatedCount;
  /**
   * The number of views of saved passes.
   *
   * @var string
   */
  public $passViewsCount;
  /**
   * The number of passes saved.
   *
   * @var string
   */
  public $passesSavedCount;

  /**
   * The number of objects created.
   *
   * @param string $objectsCreatedCount
   */
  public function setObjectsCreatedCount($objectsCreatedCount)
  {
    $this->objectsCreatedCount = $objectsCreatedCount;
  }
  /**
   * @return string
   */
  public function getObjectsCreatedCount()
  {
    return $this->objectsCreatedCount;
  }
  /**
   * The number of views of saved passes.
   *
   * @param string $passViewsCount
   */
  public function setPassViewsCount($passViewsCount)
  {
    $this->passViewsCount = $passViewsCount;
  }
  /**
   * @return string
   */
  public function getPassViewsCount()
  {
    return $this->passViewsCount;
  }
  /**
   * The number of passes saved.
   *
   * @param string $passesSavedCount
   */
  public function setPassesSavedCount($passesSavedCount)
  {
    $this->passesSavedCount = $passesSavedCount;
  }
  /**
   * @return string
   */
  public function getPassesSavedCount()
  {
    return $this->passesSavedCount;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Metric::class, 'Google_Service_Walletobjects_Metric');
