import java.util.Properties

plugins {
    id("com.android.application")
}

// Membaca lokasi Android SDK untuk memanggil adb otomatis.
// Urutan: -PsdkDir → ANDROID_HOME → local.properties sdk.dir
val resolvedSdkDir: String = run {
    (project.findProperty("sdkDir") as String?)
        ?: System.getenv("ANDROID_HOME")
        ?: runCatching {
            val props = Properties()
            rootProject.file("local.properties").takeIf { it.exists() }
                ?.inputStream()?.use { props.load(it) }
            props.getProperty("sdk.dir")
        }.getOrNull().orEmpty()
}.orEmpty()

val adbExecutable: String = run {
    val exe = if (System.getProperty("os.name").lowercase().contains("windows")) "adb.exe" else "adb"
    if (resolvedSdkDir.isBlank()) exe else "$resolvedSdkDir/platform-tools/$exe"
}

android {
    namespace = "com.presidentuniversity.madfinal"
    compileSdk = 37

    defaultConfig {
        applicationId = "com.presidentuniversity.madfinal"
        minSdk = 24
        targetSdk = 37
        versionCode = 1
        versionName = "1.0"

        testInstrumentationRunner = "androidx.test.runner.AndroidJUnitRunner"

        // Default: alias host emulator 10.0.2.2 (tanpa perlu `adb reverse`),
        // sehingga tombol Run ▶ di Android Studio langsung berfungsi.
        // Untuk HP fisik, override IP LAN mesin:
        //   ./gradlew assembleDebug -PapiBaseUrl=http://192.168.1.10:8000/api/v1/
        val apiBaseUrl = (project.findProperty("apiBaseUrl") as String?)
            ?: "http://10.0.2.2:8000/api/v1/"
        buildConfigField("String", "API_BASE_URL", "\"$apiBaseUrl\"")
    }

    buildTypes {
        release {
            isMinifyEnabled = false
            proguardFiles(getDefaultProguardFile("proguard-android-optimize.txt"), "proguard-rules.pro")
        }
    }

    buildFeatures {
        viewBinding = true
        buildConfig = true
    }

    compileOptions {
        sourceCompatibility = JavaVersion.VERSION_17
        targetCompatibility = JavaVersion.VERSION_17
    }

    testOptions {
        unitTests.isReturnDefaultValues = true
    }
}

// adb reverse otomatis: emulator di mesin ini tidak bisa menjangkau host lewat 10.0.2.2,
// jadi aplikasi memakai 127.0.0.1 + `adb reverse tcp:8000`. Task ini membuat tombol
// Run ▶ di Android Studio langsung berfungsi tanpa perintah manual.
val adbReverse = tasks.register<Exec>("adbReverse") {
    group = "install"
    description = "Teruskan localhost:8000 perangkat ke backend host (adb reverse)."
    commandLine(adbExecutable, "reverse", "tcp:8000", "tcp:8000")
    isIgnoreExitValue = true
    onlyIf { resolvedSdkDir.isNotBlank() }
}

tasks.matching { it.name.startsWith("installDebug") }.configureEach {
    dependsOn(adbReverse)
}

dependencies {
    implementation("androidx.appcompat:appcompat:1.7.0")
    implementation("com.google.android.material:material:1.12.0")
    implementation("androidx.constraintlayout:constraintlayout:2.1.4")
    implementation("androidx.recyclerview:recyclerview:1.3.2")
    implementation("androidx.swiperefreshlayout:swiperefreshlayout:1.1.0")
    implementation("androidx.activity:activity:1.9.3")
    implementation("androidx.fragment:fragment:1.8.5")
    implementation("androidx.lifecycle:lifecycle-viewmodel:2.8.7")
    implementation("androidx.lifecycle:lifecycle-livedata:2.8.7")

    implementation("com.squareup.retrofit2:retrofit:2.11.0")
    implementation("com.squareup.retrofit2:converter-gson:2.11.0")
    implementation("com.squareup.okhttp3:logging-interceptor:4.12.0")
    implementation("androidx.security:security-crypto:1.1.0-alpha06")

    testImplementation("junit:junit:4.13.2")

    androidTestImplementation("androidx.test.ext:junit:1.3.0")
    androidTestImplementation("androidx.test.espresso:espresso-core:3.7.0")
    androidTestImplementation("androidx.test:rules:1.7.0")
    androidTestImplementation("androidx.test:runner:1.7.0")
}
