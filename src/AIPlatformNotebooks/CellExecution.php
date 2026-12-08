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

class CellExecution extends \Google\Collection
{
  protected $collection_key = 'importedPackages';
  /**
   * Optional. Tags on the cell that are on a Google-maintained allowlist.
   *
   * @var string[]
   */
  public $cellTags;
  /**
   * Optional. Packages that the cell imports and that are on a Google-
   * maintained allowlist.
   *
   * @var string[]
   */
  public $importedPackages;

  /**
   * Optional. Tags on the cell that are on a Google-maintained allowlist.
   *
   * @param string[] $cellTags
   */
  public function setCellTags($cellTags)
  {
    $this->cellTags = $cellTags;
  }
  /**
   * @return string[]
   */
  public function getCellTags()
  {
    return $this->cellTags;
  }
  /**
   * Optional. Packages that the cell imports and that are on a Google-
   * maintained allowlist.
   *
   * @param string[] $importedPackages
   */
  public function setImportedPackages($importedPackages)
  {
    $this->importedPackages = $importedPackages;
  }
  /**
   * @return string[]
   */
  public function getImportedPackages()
  {
    return $this->importedPackages;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(CellExecution::class, 'Google_Service_AIPlatformNotebooks_CellExecution');
