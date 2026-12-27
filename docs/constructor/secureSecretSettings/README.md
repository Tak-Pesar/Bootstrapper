[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / secureSecretSettings

# secureSecretSettings

Secure settings

```tl
secureSecretSettings#1527bcac secure_algo:SecurePasswordKdfAlgo secure_secret:bytes secure_secret_id:long = SecureSecretSettings;
```

* ID : `#1527bcac`
* Schema : API , Layer 233
* Added : [Layer 83](../../layer/83/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/secureSecretSettings/](https://tl.liveproto.dev/constructor/secureSecretSettings/)
* Telegram docs : [core.telegram.org/constructor/secureSecretSettings](https://core.telegram.org/constructor/secureSecretSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `secure_algo` | [`SecurePasswordKdfAlgo`](../../type/SecurePasswordKdfAlgo/README.md) | Required | Secure KDF algo |
| `secure_secret` | `bytes` | Required | Secure secret |
| `secure_secret_id` | `long` | Required | Secret ID |

## Type

[`SecureSecretSettings`](../../type/SecureSecretSettings/README.md)

## Related

[`codeSettings`](../../constructor/codeSettings/README.md) , [`peerSettings`](../../constructor/peerSettings/README.md) , [`secureData`](../../constructor/secureData/README.md) , [`secureFile`](../../constructor/secureFile/README.md) , [`secureValue`](../../constructor/secureValue/README.md) , [`themeSettings`](../../constructor/themeSettings/README.md) , [`autoDownloadSettings`](../../constructor/autoDownloadSettings/README.md) , [`autoSaveSettings`](../../constructor/autoSaveSettings/README.md)

## Layer history

* [Layer 83](../../layer/83/README.md) : Added
