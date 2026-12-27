[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / uploadRingtone

# account.uploadRingtone

Upload notification sound, use [account.saveRingtone](../../method/account.saveRingtone/README.md) to convert it and add it to the list of saved notification sounds

```tl
account.uploadRingtone#831a83a2 file:InputFile file_name:string mime_type:string = Document;
```

* ID : `#831a83a2`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.uploadRingtone/](https://tl.liveproto.dev/method/account.uploadRingtone/)
* Telegram docs : [core.telegram.org/method/account.uploadRingtone](https://core.telegram.org/method/account.uploadRingtone)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `file` | [`InputFile`](../../type/InputFile/README.md) | Required | Notification sound |
| `file_name` | `string` | Required | File name |
| `mime_type` | `string` | Required | MIME type of file |

## Result

[`Document`](../../type/Document/README.md)

Constructors that can be returned : [`documentEmpty`](../../constructor/documentEmpty/README.md) , [`document`](../../constructor/document/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `RINGTONE_MIME_INVALID` | The MIME type for the ringtone is invalid |

## Related

[`account.saveRingtone`](../../method/account.saveRingtone/README.md) , [`account.getSavedRingtones`](../../method/account.getSavedRingtones/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
