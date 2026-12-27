[Overview](../../README.md) / [Layers](../../layers.md) / Layer 19

# Layer 19

Compared with layer 18

* Date : 2014-11-15
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/868b9843b03c5eaa1b93c5a32f4a38ca93649d95/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 18](../../layer/18/README.md)
* Next : [Layer 20](../../layer/20/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/19/](https://tl.liveproto.dev/layer/19/)

## Methods `+5`

### Added 5

```diff
+ account.deleteAccount#418d4e0b reason:string = Bool;
+ account.getAccountTTL#8fc711d = AccountDaysTTL;
+ account.getPrivacy#dadbc950 key:InputPrivacyKey = account.PrivacyRules;
+ account.setAccountTTL#2442485e ttl:AccountDaysTTL = Bool;
+ account.setPrivacy#c9f81ce8 key:InputPrivacyKey rules:Vector<InputPrivacyRule> = account.PrivacyRules;
```

[`account.deleteAccount`](../../method/account.deleteAccount/README.md) , [`account.getAccountTTL`](../../method/account.getAccountTTL/README.md) , [`account.getPrivacy`](../../method/account.getPrivacy/README.md) , [`account.setAccountTTL`](../../method/account.setAccountTTL/README.md) , [`account.setPrivacy`](../../method/account.setPrivacy/README.md)

## Constructors `+20 ~1`

### Added 20

```diff
+ account.privacyRules#554abb6f rules:Vector<PrivacyRule> users:Vector<User> = account.PrivacyRules;
+ accountDaysTTL#b8d0afdf days:int = AccountDaysTTL;
+ inputPrivacyKeyStatusTimestamp#4f96cb18 = InputPrivacyKey;
+ inputPrivacyValueAllowAll#184b35ce = InputPrivacyRule;
+ inputPrivacyValueAllowContacts#d09e07b = InputPrivacyRule;
+ inputPrivacyValueAllowUsers#131cc67f users:Vector<InputUser> = InputPrivacyRule;
+ inputPrivacyValueDisallowAll#d66b66c9 = InputPrivacyRule;
+ inputPrivacyValueDisallowContacts#ba52007 = InputPrivacyRule;
+ inputPrivacyValueDisallowUsers#90110467 users:Vector<InputUser> = InputPrivacyRule;
+ privacyKeyStatusTimestamp#bc2eab30 = PrivacyKey;
+ privacyValueAllowAll#65427b82 = PrivacyRule;
+ privacyValueAllowContacts#fffe1bac = PrivacyRule;
+ privacyValueAllowUsers#4d5bbe0c users:Vector<int> = PrivacyRule;
+ privacyValueDisallowAll#8b73e763 = PrivacyRule;
+ privacyValueDisallowContacts#f888fa1a = PrivacyRule;
+ privacyValueDisallowUsers#c7f49b7 users:Vector<int> = PrivacyRule;
+ updatePrivacy#ee3b272a key:PrivacyKey rules:Vector<PrivacyRule> = Update;
+ userStatusLastMonth#77ebc742 = UserStatus;
+ userStatusLastWeek#7bf09fc = UserStatus;
+ userStatusRecently#e26f42f1 = UserStatus;
```

[`account.privacyRules`](../../constructor/account.privacyRules/README.md) , [`accountDaysTTL`](../../constructor/accountDaysTTL/README.md) , [`inputPrivacyKeyStatusTimestamp`](../../constructor/inputPrivacyKeyStatusTimestamp/README.md) , [`inputPrivacyValueAllowAll`](../../constructor/inputPrivacyValueAllowAll/README.md) , [`inputPrivacyValueAllowContacts`](../../constructor/inputPrivacyValueAllowContacts/README.md) , [`inputPrivacyValueAllowUsers`](../../constructor/inputPrivacyValueAllowUsers/README.md) , [`inputPrivacyValueDisallowAll`](../../constructor/inputPrivacyValueDisallowAll/README.md) , [`inputPrivacyValueDisallowContacts`](../../constructor/inputPrivacyValueDisallowContacts/README.md) , [`inputPrivacyValueDisallowUsers`](../../constructor/inputPrivacyValueDisallowUsers/README.md) , [`privacyKeyStatusTimestamp`](../../constructor/privacyKeyStatusTimestamp/README.md) , [`privacyValueAllowAll`](../../constructor/privacyValueAllowAll/README.md) , [`privacyValueAllowContacts`](../../constructor/privacyValueAllowContacts/README.md) , [`privacyValueAllowUsers`](../../constructor/privacyValueAllowUsers/README.md) , [`privacyValueDisallowAll`](../../constructor/privacyValueDisallowAll/README.md) , [`privacyValueDisallowContacts`](../../constructor/privacyValueDisallowContacts/README.md) , [`privacyValueDisallowUsers`](../../constructor/privacyValueDisallowUsers/README.md) , [`updatePrivacy`](../../constructor/updatePrivacy/README.md) , [`userStatusLastMonth`](../../constructor/userStatusLastMonth/README.md) , [`userStatusLastWeek`](../../constructor/userStatusLastWeek/README.md) , [`userStatusRecently`](../../constructor/userStatusRecently/README.md)

### Changed 1

```diff
- contactStatus#aa77b873 user_id:int expires:int = ContactStatus;
+ contactStatus#d3680c61 user_id:int status:UserStatus = ContactStatus;
```

[`contactStatus`](../../constructor/contactStatus/README.md)

## Types `+6`

### Added 6

[`account.PrivacyRules`](../../type/account.PrivacyRules/README.md) , [`AccountDaysTTL`](../../type/AccountDaysTTL/README.md) , [`InputPrivacyKey`](../../type/InputPrivacyKey/README.md) , [`InputPrivacyRule`](../../type/InputPrivacyRule/README.md) , [`PrivacyKey`](../../type/PrivacyKey/README.md) , [`PrivacyRule`](../../type/PrivacyRule/README.md)
