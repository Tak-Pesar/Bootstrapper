[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / codeSettings

# codeSettings

Settings used by telegram servers for sending the confirm code

```tl
codeSettings#ad253d78 flags:# allow_flashcall:flags.0?true current_number:flags.1?true allow_app_hash:flags.4?true allow_missed_call:flags.5?true allow_firebase:flags.7?true unknown_number:flags.9?true logout_tokens:flags.6?Vector<bytes> token:flags.8?string app_sandbox:flags.8?Bool = CodeSettings;
```

* ID : `#ad253d78`
* Schema : API , Layer 233
* Added : [Layer 94](../../layer/94/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/codeSettings/](https://tl.liveproto.dev/constructor/codeSettings/)
* Telegram docs : [core.telegram.org/constructor/codeSettings](https://core.telegram.org/constructor/codeSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `allow_flashcall` | `true` | Flag `flags.0` | Whether to allow phone verification via phone calls |
| `current_number` | `true` | Flag `flags.1` | Pass true if the phone number is used on the current device. Ignored if allow\_flashcall is not set |
| `allow_app_hash` | `true` | Flag `flags.4` | If a token that will be included in eventually sent SMSs is required: required in newer versions of android, to use the android SMS receiver APIs |
| `allow_missed_call` | `true` | Flag `flags.5` | Whether this device supports receiving the code using the [auth.codeTypeMissedCall](../../constructor/auth.codeTypeMissedCall/README.md) method |
| `allow_firebase` | `true` | Flag `flags.7` | Whether Firebase auth is supported |
| `unknown_number` | `true` | Flag `flags.9` | Set this flag if there is a SIM card in the current device, but it is not possible to check whether the specified phone number matches the SIM's phone number |
| `logout_tokens` | `Vector<bytes>` | Optional `flags.6` | Previously stored future auth tokens, see the documentation for more info |
| `token` | `string` | Optional `flags.8` | Used only by official iOS apps for Firebase auth: device token for apple push |
| `app_sandbox` | [`Bool`](../../type/Bool/README.md) | Optional `flags.8` | Used only by official iOS apps for firebase auth: whether a sandbox-certificate will be used during transmission of the push notification |

## Type

[`CodeSettings`](../../type/CodeSettings/README.md)

## Related

[`peerSettings`](../../constructor/peerSettings/README.md) , [`themeSettings`](../../constructor/themeSettings/README.md) , [`autoDownloadSettings`](../../constructor/autoDownloadSettings/README.md) , [`autoSaveSettings`](../../constructor/autoSaveSettings/README.md) , [`botAppSettings`](../../constructor/botAppSettings/README.md) , [`botVerifierSettings`](../../constructor/botVerifierSettings/README.md) , [`disallowedGiftsSettings`](../../constructor/disallowedGiftsSettings/README.md) , [`emailVerificationCode`](../../constructor/emailVerificationCode/README.md)

## Layer history

* [Layer 178](../../layer/178/README.md) : Changed
* [Layer 152](../../layer/152/README.md) : Changed
* [Layer 135](../../layer/135/README.md) : Changed
* [Layer 104](../../layer/104/README.md) : Changed
* [Layer 94](../../layer/94/README.md) : Added
