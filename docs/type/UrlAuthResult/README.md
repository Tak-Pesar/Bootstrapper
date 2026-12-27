[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / UrlAuthResult

# UrlAuthResult

URL authorization result

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/UrlAuthResult/](https://tl.liveproto.dev/type/UrlAuthResult/)
* Telegram docs : [core.telegram.org/type/UrlAuthResult](https://core.telegram.org/type/UrlAuthResult)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`urlAuthResultRequest`](../../constructor/urlAuthResultRequest/README.md) | `#bdca6167` | Details about the authorization request, for more info click here |
| [`urlAuthResultAccepted`](../../constructor/urlAuthResultAccepted/README.md) | `#623a8fa0` | Details about an accepted authorization request, for more info click here |
| [`urlAuthResultDefault`](../../constructor/urlAuthResultDefault/README.md) | `#a9d6db1f` | Details about an accepted authorization request, for more info click here |

## Signature

```tl
urlAuthResultRequest#bdca6167 flags:# request_write_access:flags.0?true request_phone_number:flags.1?true match_codes_first:flags.5?true is_app:flags.6?true request_wallet:flags.8?true bot:User domain:string browser:flags.2?string platform:flags.2?string ip:flags.2?string region:flags.2?string match_codes:flags.3?Vector<string> user_id_hint:flags.4?long verified_app_name:flags.7?string tc_session_id:flags.9?long tc_client_id:flags.10?string = UrlAuthResult;
urlAuthResultAccepted#623a8fa0 flags:# url:flags.0?string = UrlAuthResult;
urlAuthResultDefault#a9d6db1f = UrlAuthResult;
```

## Used by

### Returned by 2

[`messages.acceptUrlAuth`](../../method/messages.acceptUrlAuth/README.md) , [`messages.requestUrlAuth`](../../method/messages.requestUrlAuth/README.md)

## Layer history

* [Layer 100](../../layer/100/README.md) : Added
