[Overview](../../README.md) / [Methods](../../methods.md) / [help](../../methods.md#help) / getConfig

# help.getConfig

Returns current configuration, including data center configuration

```tl
help.getConfig#c4f9186b = Config;
```

* ID : `#c4f9186b`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/help.getConfig/](https://tl.liveproto.dev/method/help.getConfig/)
* Telegram docs : [core.telegram.org/method/help.getConfig](https://core.telegram.org/method/help.getConfig)

## Result

[`Config`](../../type/Config/README.md)

Constructors that can be returned : [`config`](../../constructor/config/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CONNECTION_API_ID_INVALID` | The provided API id is invalid |
| 400 | `CONNECTION_APP_VERSION_EMPTY` | App version is empty |
| 400 | `CONNECTION_LAYER_INVALID` | Layer invalid |
| 400 | `DATA_INVALID` | Encrypted data invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `USERNAME_INVALID` | The provided username is not valid |
| 403 | `USER_PRIVACY_RESTRICTED` | The user's privacy settings do not allow you to do this |

## Related

[`help.getAppConfig`](../../method/help.getAppConfig/README.md) , [`help.getCdnConfig`](../../method/help.getCdnConfig/README.md) , [`help.getPassportConfig`](../../method/help.getPassportConfig/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
