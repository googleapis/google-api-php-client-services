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

namespace Google\Service\CloudKMS\Resource;

use Google\Service\CloudKMS\AsymmetricDecryptRequest;
use Google\Service\CloudKMS\AsymmetricDecryptResponse;
use Google\Service\CloudKMS\AsymmetricSignRequest;
use Google\Service\CloudKMS\AsymmetricSignResponse;
use Google\Service\CloudKMS\CryptoKeyVersion;
use Google\Service\CloudKMS\DecapsulateRequest;
use Google\Service\CloudKMS\DecapsulateResponse;
use Google\Service\CloudKMS\DestroyCryptoKeyVersionRequest;
use Google\Service\CloudKMS\ExportTrustedKeyWrappedCryptoKeyVersionResponse;
use Google\Service\CloudKMS\ImportCryptoKeyVersionRequest;
use Google\Service\CloudKMS\ImportTrustedKeyWrappedCryptoKeyVersionRequest;
use Google\Service\CloudKMS\ListCryptoKeyVersionsResponse;
use Google\Service\CloudKMS\MacSignRequest;
use Google\Service\CloudKMS\MacSignResponse;
use Google\Service\CloudKMS\MacVerifyRequest;
use Google\Service\CloudKMS\MacVerifyResponse;
use Google\Service\CloudKMS\Operation;
use Google\Service\CloudKMS\PublicKey;
use Google\Service\CloudKMS\RawDecryptRequest;
use Google\Service\CloudKMS\RawDecryptResponse;
use Google\Service\CloudKMS\RawEncryptRequest;
use Google\Service\CloudKMS\RawEncryptResponse;
use Google\Service\CloudKMS\RestoreCryptoKeyVersionRequest;

/**
 * The "cryptoKeyVersions" collection of methods.
 * Typical usage is:
 *  <code>
 *   $cloudkmsService = new Google\Service\CloudKMS(...);
 *   $cryptoKeyVersions = $cloudkmsService->projects_locations_keyRings_cryptoKeys_cryptoKeyVersions;
 *  </code>
 */
class ProjectsLocationsKeyRingsCryptoKeysCryptoKeyVersions extends \Google\Service\Resource
{
  /**
   * Decrypts data that was encrypted with a public key retrieved from
   * GetPublicKey corresponding to a CryptoKeyVersion with CryptoKey.purpose
   * ASYMMETRIC_DECRYPT. (cryptoKeyVersions.asymmetricDecrypt)
   *
   * @param string $name Required. The resource name of the CryptoKeyVersion to
   * use for decryption.
   * @param AsymmetricDecryptRequest $postBody
   * @param array $optParams Optional parameters.
   * @return AsymmetricDecryptResponse
   * @throws \Google\Service\Exception
   */
  public function asymmetricDecrypt($name, AsymmetricDecryptRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('asymmetricDecrypt', [$params], AsymmetricDecryptResponse::class);
  }
  /**
   * Signs data using a CryptoKeyVersion with CryptoKey.purpose ASYMMETRIC_SIGN,
   * producing a signature that can be verified with the public key retrieved from
   * GetPublicKey. (cryptoKeyVersions.asymmetricSign)
   *
   * @param string $name Required. The resource name of the CryptoKeyVersion to
   * use for signing.
   * @param AsymmetricSignRequest $postBody
   * @param array $optParams Optional parameters.
   * @return AsymmetricSignResponse
   * @throws \Google\Service\Exception
   */
  public function asymmetricSign($name, AsymmetricSignRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('asymmetricSign', [$params], AsymmetricSignResponse::class);
  }
  /**
   * Create a new CryptoKeyVersion in a CryptoKey. The server will assign the next
   * sequential id. If unset, state will be set to ENABLED. # IAM Permissions
   * Authorization requires the following IAM permission on the specified resource
   * `parent`: - `cloudkms.cryptoKeyVersions.create` Some key configurations
   * require the following additional permissions: - `cloudkms.ekmConnections.use`
   * on the `EkmConnection` specified in ekm_connection_backend_override when set
   * - `cloudkms.cryptoKeyVersions.manageRawPKCS1Keys` on `parent` when the parent
   * key's algorithm is `RSA_SIGN_RAW_PKCS1_2048`, `RSA_SIGN_RAW_PKCS1_3072`, or
   * `RSA_SIGN_RAW_PKCS1_4096` - `cloudkms.cryptoKeyVersions.manageRawAesCbcKeys`
   * on `parent` when the parent key's algorithm is `AES_128_CBC` or `AES_256_CBC`
   * - `cloudkms.cryptoKeyVersions.manageRawAesCtrKeys` on `parent` when the
   * parent key's algorithm is `AES_128_CTR` or `AES_256_CTR`
   * (cryptoKeyVersions.create)
   *
   * @param string $parent Required. The name of the CryptoKey associated with the
   * CryptoKeyVersions.
   * @param CryptoKeyVersion $postBody
   * @param array $optParams Optional parameters.
   * @return CryptoKeyVersion
   * @throws \Google\Service\Exception
   */
  public function create($parent, CryptoKeyVersion $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], CryptoKeyVersion::class);
  }
  /**
   * Decapsulates data that was encapsulated with a public key retrieved from
   * GetPublicKey corresponding to a CryptoKeyVersion with CryptoKey.purpose
   * KEY_ENCAPSULATION. (cryptoKeyVersions.decapsulate)
   *
   * @param string $name Required. The resource name of the CryptoKeyVersion to
   * use for decapsulation.
   * @param DecapsulateRequest $postBody
   * @param array $optParams Optional parameters.
   * @return DecapsulateResponse
   * @throws \Google\Service\Exception
   */
  public function decapsulate($name, DecapsulateRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('decapsulate', [$params], DecapsulateResponse::class);
  }
  /**
   * Permanently deletes the given CryptoKeyVersion. Only possible if the version
   * has not been previously imported and if its state is one of DESTROYED,
   * IMPORT_FAILED, or GENERATION_FAILED. Successfully imported CryptoKeyVersions
   * cannot be deleted at this time. The specified version will be immediately and
   * permanently deleted upon calling this method. This action cannot be undone.
   * (cryptoKeyVersions.delete)
   *
   * @param string $name Required. The name of the CryptoKeyVersion to delete.
   * @param array $optParams Optional parameters.
   * @return Operation
   * @throws \Google\Service\Exception
   */
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  /**
   * Schedule a CryptoKeyVersion for destruction. Upon calling this method,
   * CryptoKeyVersion.state will be set to DESTROY_SCHEDULED, and destroy_time
   * will be set to the time destroy_scheduled_duration in the future. At that
   * time, the state will automatically change to DESTROYED, and the key material
   * will be irrevocably destroyed. Before the destroy_time is reached,
   * RestoreCryptoKeyVersion may be called to reverse the process.
   * (cryptoKeyVersions.destroy)
   *
   * @param string $name Required. The resource name of the CryptoKeyVersion to
   * destroy.
   * @param DestroyCryptoKeyVersionRequest $postBody
   * @param array $optParams Optional parameters.
   * @return CryptoKeyVersion
   * @throws \Google\Service\Exception
   */
  public function destroy($name, DestroyCryptoKeyVersionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('destroy', [$params], CryptoKeyVersion::class);
  }
  /**
   * Exports a CryptoKeyVersion with a trusted key. The CryptoKeyVersion must have
   * trusted_wrapping_enabled set to true. The CryptoKeyVersion of the
   * [wrapping_key] must have the AES_WRAPPING purpose. The [wrapping_key] must
   * have the AES_256_KWP algorithm. # IAM Permissions Authorization requires the
   * following IAM permissions: - `cloudkms.cryptoKeyVersions.get` on `name` -
   * `cloudkms.cryptoKeyVersions.trustedImportExport` on `wrapping_key`
   * (cryptoKeyVersions.exportTrustedKeyWrappedCryptoKeyVersion)
   *
   * @param string $name Required. The name of the CryptoKeyVersion to export. The
   * CryptoKeyVersion must have trusted_wrapping_enabled set to true.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string wrappingKey Required. The name of the CryptoKeyVersion to
   * use as a wrapping key. The CryptoKeyVersion must have hsm_trusted set to
   * true.
   * @return ExportTrustedKeyWrappedCryptoKeyVersionResponse
   * @throws \Google\Service\Exception
   */
  public function exportTrustedKeyWrappedCryptoKeyVersion($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('exportTrustedKeyWrappedCryptoKeyVersion', [$params], ExportTrustedKeyWrappedCryptoKeyVersionResponse::class);
  }
  /**
   * Returns metadata for a given CryptoKeyVersion. (cryptoKeyVersions.get)
   *
   * @param string $name Required. The name of the CryptoKeyVersion to get.
   * @param array $optParams Optional parameters.
   * @return CryptoKeyVersion
   * @throws \Google\Service\Exception
   */
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CryptoKeyVersion::class);
  }
  /**
   * Returns the public key for the given CryptoKeyVersion. The CryptoKey.purpose
   * must be ASYMMETRIC_SIGN or ASYMMETRIC_DECRYPT.
   * (cryptoKeyVersions.getPublicKey)
   *
   * @param string $name Required. The name of the CryptoKeyVersion public key to
   * get.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string publicKeyFormat Optional. The PublicKey format specified by
   * the user. This field is required for PQC algorithms. If specified, the public
   * key will be exported through the public_key field in the requested format.
   * Otherwise, the pem field will be populated for non-PQC algorithms, and an
   * error will be returned for PQC algorithms.
   * @return PublicKey
   * @throws \Google\Service\Exception
   */
  public function getPublicKey($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getPublicKey', [$params], PublicKey::class);
  }
  /**
   * Import wrapped key material into a CryptoKeyVersion. All requests must
   * specify a CryptoKey. If a CryptoKeyVersion is additionally specified in the
   * request, key material will be reimported into that version. Otherwise, a new
   * version will be created, and will be assigned the next sequential id within
   * the CryptoKey. # IAM Permissions Authorization requires the following IAM
   * permissions: - `cloudkms.cryptoKeyVersions.create` on `parent` when creating
   * a new CryptoKeyVersion (when `crypto_key_version` is not specified), or
   * `cloudkms.cryptoKeyVersions.update` on `crypto_key_version` when reimporting
   * into an existing version - `cloudkms.importJobs.useToImport` on `import_job`
   * Some key configurations require the following additional permissions: -
   * `cloudkms.cryptoKeyVersions.manageRawPKCS1Keys` on `parent` when `algorithm`
   * is `RSA_SIGN_RAW_PKCS1_2048`, `RSA_SIGN_RAW_PKCS1_3072`, or
   * `RSA_SIGN_RAW_PKCS1_4096` - `cloudkms.cryptoKeyVersions.manageRawAesCbcKeys`
   * on `parent` when `algorithm` is `AES_128_CBC` or `AES_256_CBC` -
   * `cloudkms.cryptoKeyVersions.manageRawAesCtrKeys` on `parent` when `algorithm`
   * is `AES_128_CTR` or `AES_256_CTR` (cryptoKeyVersions.import)
   *
   * @param string $parent Required. The name of the CryptoKey to be imported
   * into. The create permission is only required on this key when creating a new
   * CryptoKeyVersion.
   * @param ImportCryptoKeyVersionRequest $postBody
   * @param array $optParams Optional parameters.
   * @return CryptoKeyVersion
   * @throws \Google\Service\Exception
   */
  public function import($parent, ImportCryptoKeyVersionRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('import', [$params], CryptoKeyVersion::class);
  }
  /**
   * Import wrapped key material into a CryptoKeyVersion with a trusted key. All
   * requests must specify a CryptoKey. If a CryptoKeyVersion is additionally
   * specified in the request, key material will be reimported into that version.
   * Otherwise, a new version will be created, and will be assigned the next
   * sequential id within the CryptoKey. The CryptoKeyVersion will have
   * trusted_wrapping_enabled set to true. # IAM Permissions Authorization
   * requires the following IAM permissions: - `cloudkms.cryptoKeyVersions.create`
   * on `parent` when creating a new CryptoKeyVersion (when `crypto_key_version`
   * is not specified), or `cloudkms.cryptoKeyVersions.update` on
   * `crypto_key_version` when reimporting into an existing version -
   * `cloudkms.cryptoKeyVersions.trustedImportExport` on `importing_key`
   * (cryptoKeyVersions.importTrustedKeyWrappedCryptoKeyVersion)
   *
   * @param string $parent Required. The name of the CryptoKey to be imported
   * into.
   * @param ImportTrustedKeyWrappedCryptoKeyVersionRequest $postBody
   * @param array $optParams Optional parameters.
   * @return CryptoKeyVersion
   * @throws \Google\Service\Exception
   */
  public function importTrustedKeyWrappedCryptoKeyVersion($parent, ImportTrustedKeyWrappedCryptoKeyVersionRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('importTrustedKeyWrappedCryptoKeyVersion', [$params], CryptoKeyVersion::class);
  }
  /**
   * Lists CryptoKeyVersions.
   * (cryptoKeyVersions.listProjectsLocationsKeyRingsCryptoKeysCryptoKeyVersions)
   *
   * @param string $parent Required. The resource name of the CryptoKey to list,
   * in the format `projects/locations/keyRings/cryptoKeys`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string filter Optional. Only include resources that match the
   * filter in the response. For more information, see [Sorting and filtering list
   * results](https://cloud.google.com/kms/docs/sorting-and-filtering).
   * @opt_param string orderBy Optional. Specify how the results should be sorted.
   * If not specified, the results will be sorted in the default order. For more
   * information, see [Sorting and filtering list
   * results](https://cloud.google.com/kms/docs/sorting-and-filtering).
   * @opt_param int pageSize Optional. Optional limit on the number of
   * CryptoKeyVersions to include in the response. Further CryptoKeyVersions can
   * subsequently be obtained by including the
   * ListCryptoKeyVersionsResponse.next_page_token in a subsequent request. If
   * unspecified, the server will pick an appropriate default.
   * @opt_param string pageToken Optional. Optional pagination token, returned
   * earlier via ListCryptoKeyVersionsResponse.next_page_token.
   * @opt_param string view The fields to include in the response.
   * @return ListCryptoKeyVersionsResponse
   * @throws \Google\Service\Exception
   */
  public function listProjectsLocationsKeyRingsCryptoKeysCryptoKeyVersions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCryptoKeyVersionsResponse::class);
  }
  /**
   * Signs data using a CryptoKeyVersion with CryptoKey.purpose MAC, producing a
   * tag that can be verified by another source with the same key.
   * (cryptoKeyVersions.macSign)
   *
   * @param string $name Required. The resource name of the CryptoKeyVersion to
   * use for signing.
   * @param MacSignRequest $postBody
   * @param array $optParams Optional parameters.
   * @return MacSignResponse
   * @throws \Google\Service\Exception
   */
  public function macSign($name, MacSignRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('macSign', [$params], MacSignResponse::class);
  }
  /**
   * Verifies MAC tag using a CryptoKeyVersion with CryptoKey.purpose MAC, and
   * returns a response that indicates whether or not the verification was
   * successful. (cryptoKeyVersions.macVerify)
   *
   * @param string $name Required. The resource name of the CryptoKeyVersion to
   * use for verification.
   * @param MacVerifyRequest $postBody
   * @param array $optParams Optional parameters.
   * @return MacVerifyResponse
   * @throws \Google\Service\Exception
   */
  public function macVerify($name, MacVerifyRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('macVerify', [$params], MacVerifyResponse::class);
  }
  /**
   * Update a CryptoKeyVersion's metadata. state may be changed between ENABLED
   * and DISABLED using this method. See DestroyCryptoKeyVersion and
   * RestoreCryptoKeyVersion to move between other states. # IAM Permissions
   * Authorization requires the following IAM permission on the specified resource
   * `crypto_key_version.name`: - `cloudkms.cryptoKeyVersions.update` In addition,
   * when changing the `EkmConnection` associated with an `EXTERNAL_VPC` key
   * version (for example, when updating ekm_connection_backend_override or
   * changing protection_level from `EXTERNAL` to `EXTERNAL_VPC`), authorization
   * requires the following IAM permission on the target `EkmConnection`: -
   * `cloudkms.ekmConnections.use` (cryptoKeyVersions.patch)
   *
   * @param string $name Identifier. The resource name for this CryptoKeyVersion
   * in the format `projects/locations/keyRings/cryptoKeys/cryptoKeyVersions`.
   * @param CryptoKeyVersion $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string updateMask Required. List of fields to be updated in this
   * request.
   * @return CryptoKeyVersion
   * @throws \Google\Service\Exception
   */
  public function patch($name, CryptoKeyVersion $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], CryptoKeyVersion::class);
  }
  /**
   * Decrypts data that was originally encrypted using a raw cryptographic
   * mechanism. The CryptoKey.purpose must be RAW_ENCRYPT_DECRYPT.
   * (cryptoKeyVersions.rawDecrypt)
   *
   * @param string $name Required. The resource name of the CryptoKeyVersion to
   * use for decryption.
   * @param RawDecryptRequest $postBody
   * @param array $optParams Optional parameters.
   * @return RawDecryptResponse
   * @throws \Google\Service\Exception
   */
  public function rawDecrypt($name, RawDecryptRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('rawDecrypt', [$params], RawDecryptResponse::class);
  }
  /**
   * Encrypts data using portable cryptographic primitives. Most users should
   * choose Encrypt and Decrypt rather than their raw counterparts. The
   * CryptoKey.purpose must be RAW_ENCRYPT_DECRYPT. (cryptoKeyVersions.rawEncrypt)
   *
   * @param string $name Required. The resource name of the CryptoKeyVersion to
   * use for encryption.
   * @param RawEncryptRequest $postBody
   * @param array $optParams Optional parameters.
   * @return RawEncryptResponse
   * @throws \Google\Service\Exception
   */
  public function rawEncrypt($name, RawEncryptRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('rawEncrypt', [$params], RawEncryptResponse::class);
  }
  /**
   * Restore a CryptoKeyVersion in the DESTROY_SCHEDULED state. Upon restoration
   * of the CryptoKeyVersion, state will be set to DISABLED, and destroy_time will
   * be cleared. (cryptoKeyVersions.restore)
   *
   * @param string $name Required. The resource name of the CryptoKeyVersion to
   * restore.
   * @param RestoreCryptoKeyVersionRequest $postBody
   * @param array $optParams Optional parameters.
   * @return CryptoKeyVersion
   * @throws \Google\Service\Exception
   */
  public function restore($name, RestoreCryptoKeyVersionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('restore', [$params], CryptoKeyVersion::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ProjectsLocationsKeyRingsCryptoKeysCryptoKeyVersions::class, 'Google_Service_CloudKMS_Resource_ProjectsLocationsKeyRingsCryptoKeysCryptoKeyVersions');
