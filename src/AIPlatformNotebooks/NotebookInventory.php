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

class NotebookInventory extends \Google\Model
{
  /**
   * Notebook (.ipynb) files under the Jupyter root directory.
   *
   * @var int
   */
  public $notebookCount;

  /**
   * Notebook (.ipynb) files under the Jupyter root directory.
   *
   * @param int $notebookCount
   */
  public function setNotebookCount($notebookCount)
  {
    $this->notebookCount = $notebookCount;
  }
  /**
   * @return int
   */
  public function getNotebookCount()
  {
    return $this->notebookCount;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(NotebookInventory::class, 'Google_Service_AIPlatformNotebooks_NotebookInventory');
